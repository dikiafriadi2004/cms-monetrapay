<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageComponent;
use App\Traits\RespondsWithError;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageBuilderController extends Controller
{
    use RespondsWithError, AuthorizesRequests;

    /**
     * Sanitize HTML saved from the GrapesJS visual editor.
     *
     * HTMLPurifier is deliberately NOT used here: its HTML 4.01 doctype
     * does not know modern layout elements/CSS (main, flex, grid, …), and
     * each unsupported item raises an E_USER_WARNING that Laravel turns
     * into a 500, besides silently stripping the layout. Visual editor
     * output is admin-authored, so we instead neutralize the classic
     * stored-XSS vectors:
     *   - <script> blocks
     *   - on* event-handler attributes
     *   - javascript: and data:text/html URIs
     */
    protected function sanitizeBuilderHtml(?string $html): string
    {
        $html = (string) $html;

        // Remove <script …> … </script> and <script …/>
        $html = preg_replace('#<script\b[^>]*>.*?</script\s*>#is', '', $html);
        $html = preg_replace('#<script\b[^>]*/?>#is', '', $html);

        // Remove on*= event-handler attributes (onclick, onload, onerror, …)
        // Negative lookbehind (?<![a-z0-9-]) ensures data-onfoo="bar" is not matched.
        $html = preg_replace('/(?<![a-z0-9-])\bon[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // Remove javascript: / vbscript: / data:text/html URIs in href/src/action
        $html = preg_replace_callback(
            '/\b(href|src|action|formaction|poster|data)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i',
            function ($m) {
                $url = trim($m[2], "\"'");
                if (preg_match('/^\s*(javascript|vbscript)\s*:/i', $url)
                    || preg_match('/^\s*data\s*:\s*text\/html/i', $url)) {
                    return $m[1] . '=""';
                }
                return $m[0];
            },
            $html
        );

        return $html;
    }

    /**
     * Available component types
     */
    protected array $componentTypes = [
        'hero' => ['name' => 'Hero Section', 'icon' => 'star', 'category' => 'headers'],
        'text' => ['name' => 'Text Block', 'icon' => 'text', 'category' => 'content'],
        'gallery' => ['name' => 'Image Gallery', 'icon' => 'image', 'category' => 'media'],
        'contact-form' => ['name' => 'Contact Form', 'icon' => 'mail', 'category' => 'forms'],
        'cta' => ['name' => 'Call to Action', 'icon' => 'arrow-right', 'category' => 'conversion'],
        'features' => ['name' => 'Features Grid', 'icon' => 'grid', 'category' => 'content'],
        'testimonials' => ['name' => 'Testimonials', 'icon' => 'message-square', 'category' => 'social'],
        'pricing' => ['name' => 'Pricing Tables', 'icon' => 'dollar-sign', 'category' => 'conversion'],
        'team' => ['name' => 'Team Members', 'icon' => 'users', 'category' => 'content'],
        'faq' => ['name' => 'FAQ Accordion', 'icon' => 'help-circle', 'category' => 'content'],
        'video' => ['name' => 'Video Embed', 'icon' => 'video', 'category' => 'media'],
        'map' => ['name' => 'Map Location', 'icon' => 'map-pin', 'category' => 'content'],
        'social' => ['name' => 'Social Media', 'icon' => 'share-2', 'category' => 'social'],
        'newsletter' => ['name' => 'Newsletter Signup', 'icon' => 'send', 'category' => 'forms'],
        'html' => ['name' => 'Custom HTML', 'icon' => 'code', 'category' => 'advanced'],
    ];

    /**
     * Show page builder index (list of pages using page builder)
     */
    public function index(): View
    {
        return view('admin.page-builder.index');
    }

    /**
     * Show page builder editor
     */
    public function edit(Page $page)
    {
        // Check if page exists
        if (!$page || !$page->exists) {
            return redirect()->route('admin.pages.index')
                ->with('error', 'Page not found. Please select a valid page.');
        }

        // Check if page builder is enabled for this page
        if (!$page->use_page_builder) {
            return redirect()->route('admin.pages.edit', $page->id)
                ->with('warning', 'Page Builder is not enabled for this page. Please enable "Use Page Builder" toggle first.');
        }

        // Load components relationship
        $page->load('components');

        return view('admin.page-builder.edit', [
            'page' => $page,
            'componentTypes' => $this->componentTypes,
        ]);
    }

    /**
     * Get available components (API)
     */
    public function components(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'components' => $this->componentTypes,
        ]);
    }

    /**
     * Save page components.
     * Accepts two formats:
     *  - JSON bulk: { components: [{component_type, content, settings, sort_order, is_visible}] }
     *  - Form single: component_type, content (JSON string), sort_order, is_visible
     */
    public function save(Request $request, Page $page): JsonResponse|RedirectResponse
    {
        try {
            // --- Format 1: JSON bulk save (future drag-drop UI) ---
            if ($request->has('components') && is_array($request->input('components'))) {
                $validated = $request->validate([
                    'components'                  => 'required|array',
                    'components.*.component_type' => 'required|string',
                    'components.*.content'        => 'present|array',
                    'components.*.settings'       => 'nullable|array',
                    'components.*.sort_order'     => 'required|integer',
                    'components.*.is_visible'     => 'required|boolean',
                ]);

                $page->components()->delete();

                foreach ($validated['components'] as $componentData) {
                    $page->components()->create($componentData);
                }

                $page->update(['use_page_builder' => true]);

                return $this->successResponse('Komponen berhasil disimpan!');
            }

            // --- Format 2: Single component from admin form ---
            $validated = $request->validate([
                'component_type' => 'required|string|in:' . implode(',', array_keys($this->componentTypes)),
                'content'        => 'required|string',   // JSON string from textarea
                'sort_order'     => 'nullable|integer',
                'is_visible'     => 'nullable',
            ]);

            // Decode content JSON
            $contentDecoded = json_decode($validated['content'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['content' => 'Format JSON tidak valid: ' . json_last_error_msg()]);
            }

            $page->components()->create([
                'component_type' => $validated['component_type'],
                'content'        => $contentDecoded,
                'settings'       => [],
                'sort_order'     => $validated['sort_order'] ?? ($page->components()->max('sort_order') + 1),
                'is_visible'     => $request->boolean('is_visible', true),
            ]);

            $page->update(['use_page_builder' => true]);

            return redirect()->route('admin.page-builder.edit', $page)
                ->with('success', 'Komponen berhasil ditambahkan!');

        } catch (\Throwable $e) {
            return $this->handleError($e, 'Gagal menyimpan komponen.');
        }
    }

    /**
     * Preview page with components
     */
    public function preview(Page $page): View
    {
        $page->load('visibleComponents');

        return view('admin.page-builder.preview', compact('page'));
    }

    /**
     * Delete a component
     */
    public function deleteComponent(PageComponent $component): JsonResponse
    {
        try {
            $component->delete();

            return $this->successResponse('Component deleted successfully!');
        } catch (\Throwable $e) {
            return $this->handleError($e, 'Failed to delete component.');
        }
    }

    /**
     * Show GrapesJS visual editor for a page.
     */
    public function grapesjsEdit(Page $page): View|RedirectResponse
    {
        if (!$page || !$page->exists) {
            return redirect()->route('admin.pages.index')
                ->with('error', 'Page not found.');
        }

        // Auto-enable page builder when opening GrapesJS editor
        if (!$page->use_page_builder) {
            $page->update(['use_page_builder' => true]);
        }

        return view('admin.page-builder.grapesjs', compact('page'));
    }

    /**
     * Save GrapesJS editor data.
     */
    public function grapesjsSave(Request $request, Page $page): JsonResponse
    {
        try {
            $validated = $request->validate([
                'gjs_html'       => 'nullable|string',
                'gjs_css'        => 'nullable|string',
                'gjs_components' => 'nullable|string',
                'gjs_styles'     => 'nullable|string',
            ]);

            // Sanitize HTML: strip <script>, on* attributes, javascript: URIs
            // Also strip the <body> wrapper that editor.getHtml() always adds —
            // storing <body> inside page->content causes invalid markup in frontend.
            $rawHtml = $validated['gjs_html'] ?? '';
            $rawHtml = preg_replace('/^\s*<body[^>]*>/i', '', $rawHtml);
            $rawHtml = preg_replace('/<\/body\s*>\s*$/i', '', $rawHtml);
            $cleanHtml = $this->sanitizeBuilderHtml($rawHtml);

            // Sanitize CSS: prevent </style> injection and javascript: in values
            // Strip only protectedCss global reset rules that GrapesJS appends.
            // We preserve the original class-based CSS (gjs_css) and also save
            // the editor's computed CSS into gjs_styles so both are rendered.
            $rawCss = $validated['gjs_css'] ?? '';
            $cleanCss = preg_replace('/<\/style\s*>/i', '', $rawCss);
            $cleanCss = preg_replace('/javascript\s*:/i', '', $cleanCss);
            // Strip global reset rules injected by GrapesJS protectedCss
            $cleanCss = preg_replace('/\*\s*\{[^}]*box-sizing[^}]*\}/s', '', $cleanCss);
            $cleanCss = preg_replace('/body\s*\{[^}]*font-family[^}]*\}/s', '', $cleanCss);
            $cleanCss = preg_replace('/img\s*\{[^}]*max-width[^}]*\}/s', '', $cleanCss);
            $cleanCss = preg_replace('/a\s*\{[^}]*color:\s*inherit[^}]*\}/s', '', $cleanCss);
            $cleanCss = preg_replace('/section\s*,\s*div\s*\{[^}]*\}/s', '', $cleanCss);
            $cleanCss = preg_replace('/\[data-gjs-type="wrapper"\][^}]*\}/s', '', $cleanCss);
            $cleanCss = preg_replace('/\*\{box-sizing:[^}]*\}/s', '', $cleanCss);

            // gjs_components and gjs_styles are JSON strings (GrapesJS project data),
            // not HTML — do not run the HTML sanitizer on them or it will corrupt
            // JSON keys/values that contain substrings like "onChange" or "javascript:".
            // Validate that they are either empty or parseable JSON objects/arrays.
            $gjsComponents = $validated['gjs_components'] ?? '';
            $gjsStyles     = $validated['gjs_styles'] ?? '';

            $projectData = null;
            if ($gjsComponents !== '') {
                $projectData = json_decode($gjsComponents, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data komponen tidak valid (bukan JSON): ' . json_last_error_msg(),
                    ], 422);
                }
            }

            if ($gjsStyles !== '') {
                $decoded = json_decode($gjsStyles, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Data styles tidak valid (bukan JSON): ' . json_last_error_msg(),
                    ], 422);
                }
            }

            // When gjs_components is a GrapesJS project data object, extract CSS
            // from its `styles` array so that class-based rules (e.g. .kontak-hero)
            // survive a save/reload cycle without depending on gjs_css being pre-set.
            $existingCss = $page->gjs_css ?? '';
            $finalCss    = !empty(trim($cleanCss)) ? $cleanCss : $existingCss;

            if (is_array($projectData) && isset($projectData['styles']) && is_array($projectData['styles'])) {
                $extractedCss = '';
                foreach ($projectData['styles'] as $rule) {
                    $selectors    = $rule['selectors'] ?? [];
                    $selectorsAdd = $rule['selectorsAdd'] ?? '';
                    $selectorStr  = implode(',', array_map(function ($s) {
                        if (is_string($s)) return '.' . $s;
                        $type = $s['type'] ?? 0;
                        $name = $s['name'] ?? '';
                        return $type === 1 ? '.' . $name : $name;
                    }, $selectors));
                    if (!empty($selectorsAdd)) {
                        $selectorStr = trim($selectorStr) . $selectorsAdd;
                    }
                    if (empty($selectorStr) || $selectorStr === '*') continue;
                    $style = $rule['style'] ?? [];
                    $declarations = '';
                    foreach ($style as $prop => $val) {
                        if (is_string($val) && trim($val) !== '') {
                            $declarations .= $prop . ':' . $val . ';';
                        }
                    }
                    if ($declarations) {
                        $extractedCss .= $selectorStr . '{' . $declarations . "}\n";
                    }
                }
                if (!empty(trim($extractedCss))) {
                    // Prepend Google Fonts import if the existing css has it
                    $fontImport = '';
                    if (!empty($existingCss) && strpos($existingCss, '@import') !== false) {
                        preg_match('/@import[^;]+;/', $existingCss, $m);
                        if (!empty($m[0])) {
                            $fontImport = $m[0] . "\n";
                        }
                    }
                    $finalCss = $fontImport . $extractedCss;
                }
            }

            // When gjs_components is a GrapesJS project data object, also regenerate
            // the `content` (HTML) column from the editor's getHtml() output so that
            // the frontend always gets the latest HTML from the editor.
            // The $cleanHtml from editor.getHtml() is already stripped of <body> wrapper above.
            $finalContent = $cleanHtml;
            if (is_array($projectData) && isset($projectData['pages']) && empty(trim($cleanHtml))) {
                // If editor sent empty html but project data exists, keep existing content
                $finalContent = $page->content ?? '';
            }

            $page->update([
                'content'          => $finalContent,
                'gjs_css'          => $finalCss,
                'gjs_components'   => $gjsComponents,
                'gjs_styles'       => $gjsStyles,
                'use_page_builder' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Halaman berhasil disimpan!',
            ]);
        } catch (\Throwable $e) {
            return $this->handleError($e, 'Gagal menyimpan halaman GrapesJS.');
        }
    }

    /**
     * Load GrapesJS editor data for a page.
     */
    public function grapesjsLoad(Page $page): JsonResponse
    {
        return response()->json([
            'success'        => true,
            'gjs_html'       => $page->content ?? '',
            'gjs_css'        => $page->gjs_css ?? '',
            'gjs_components' => $page->gjs_components ?? '',
            'gjs_styles'     => $page->gjs_styles ?? '',
        ]);
    }
}
