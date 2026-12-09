<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\ContentEnhancer;
use App\Services\SeoService;

class PageFrontController extends Controller
{
    public function __construct(
        protected SeoService $seoService,
        protected ContentEnhancer $contentEnhancer,
    ) {}

    /**
     * Show a page by slug.
     *
     * Two modes:
     *  - use_page_builder = true  → GrapesJS visual editor output (grapesjs.blade.php)
     *  - use_page_builder = false → TinyMCE content + chosen template
     */
    public function show(string $slug)
    {
        $segments  = array_values(array_filter(explode('/', trim($slug, '/'))));
        $page      = null;
        $parentId  = null;

        foreach ($segments as $i => $segment) {
            $query = Page::where('slug', $segment)->where('status', 'published');
            if ($i > 0) {
                $query->where('parent_id', $parentId);
            }
            $page = $query->first();
            if (! $page) break;
            $parentId = $page->id;
        }

        if (! $page) {
            return response()->view('frontend.page.not-found', ['slug' => $slug], 404);
        }

        $canonicalUrl   = $this->seoService->getCanonicalUrl($page);
        $metaTags       = $this->seoService->getMetaTags($page);
        $ogTags         = $this->seoService->getOpenGraphTags($page, $canonicalUrl);
        $twitterTags    = $this->seoService->getTwitterCardTags($page);
        $structuredData = $this->seoService->getStructuredData($page);
        $breadcrumbs    = $this->buildBreadcrumbs($page);

        // ── Mode 1: Visual Editor (GrapesJS) ────────────────────────────────
        if ($page->use_page_builder) {
            return view('frontend.page.grapesjs', compact(
                'page', 'breadcrumbs', 'canonicalUrl',
                'metaTags', 'ogTags', 'twitterTags', 'structuredData',
            ));
        }

        // ── Mode 2: TinyMCE content + template ──────────────────────────────
        $page->content = $this->contentEnhancer->enhance($page->content ?? '');
        // Sanitize to prevent stored XSS from TinyMCE content
        $page->content = \Purifier::clean($page->content, 'blog');

        $templateMap = [
            'full-width'    => 'frontend.page.template-full-width',
            'sidebar-right' => 'frontend.page.template-sidebar-right',
            'sidebar-left'  => 'frontend.page.template-sidebar-left',
            'landing'       => 'frontend.page.template-landing',
            'docs'          => 'frontend.page.template-docs',
        ];

        $viewName = $templateMap[$page->template] ?? 'frontend.page.show';

        if (! view()->exists($viewName)) {
            $viewName = 'frontend.page.show';
        }

        return view($viewName, compact(
            'page', 'breadcrumbs', 'canonicalUrl',
            'metaTags', 'ogTags', 'twitterTags', 'structuredData',
        ));
    }

    protected function buildBreadcrumbs(Page $page): array
    {
        $current       = $page;
        $ancestorSlugs = [];
        $maxDepth      = 10;

        while ($current->parent_id && $maxDepth-- > 0) {
            $parent = Page::find($current->parent_id);
            if (! $parent) break;
            array_unshift($ancestorSlugs, $parent);
            $current = $parent;
        }

        $items = [];
        $path  = [];
        foreach ($ancestorSlugs as $ancestor) {
            $path[]  = $ancestor->slug;
            $items[] = ['label' => $ancestor->title, 'url' => url('/' . implode('/', $path))];
        }

        $items[] = ['label' => $page->title, 'url' => ''];

        return $items;
    }
}
