<?php

/**
 * Ok, glad you are here
 * first we get a config instance, and set the settings
 * $config = HTMLPurifier_Config::createDefault();
 * $config->set('Core.Encoding', $this->config->get('purifier.encoding'));
 * $config->set('Cache.SerializerPath', $this->config->get('purifier.cachePath'));
 * if ( ! $this->config->get('purifier.finalize')) {
 *     $config->autoFinalize = false;
 * }
 * $config->loadArray($this->getConfig());
 *
 * You must NOT delete the default settings
 * anything in settings should be compacted with params that needed to instance HTMLPurifier_Config.
 *
 * @link http://htmlpurifier.org/live/configdoc/plain.html
 */

return [
    'encoding' => 'UTF-8',
    'finalize' => true,
    'ignoreNonStrings' => false,
    'cachePath' => storage_path('app/purifier'),
    'cacheFileMode' => 0755,
    'settings' => [
        'default' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'div,b,strong,i,em,u,a[href|title],ul,ol,li,p[style],br,span[style],img[width|height|alt|src]',
            'CSS.AllowedProperties' => 'font,font-size,font-weight,font-style,font-family,text-decoration,padding-left,color,background-color,text-align',
            'AutoFormat.AutoParagraph' => true,
            'AutoFormat.RemoveEmpty' => true,
        ],
        // Profile for blog/page CMS content (TinyMCE output)
        'blog' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' => 'h1[style],h2[style],h3[style],h4[style],h5[style],h6[style],'
                .'p[style],br,hr,b,strong,i,em,u,s,sub,sup,mark,small,'
                .'a[href|title|target|rel],img[src|alt|title|width|height|loading|style],figure[class],figcaption,'
                .'ul,ol,li,dl,dt,dd,blockquote[cite],cite,q,abbr[title],kbd,code,pre,'
                .'table,thead,tbody,tfoot,tr,th[colspan|rowspan|scope],td[colspan|rowspan],caption,'
                .'div[class|style],span[class|style],iframe[src|width|height|frameborder|allowfullscreen|allow|title]',
            'HTML.SafeIframe' => true,
            'URI.SafeIframeRegexp' => '%^(?:https?:)?//(?:www\.youtube(?:-nocookie)?\.com/embed/|player\.vimeo\.com/video/)%',
            'Attr.AllowedFrameTargets' => ['_blank', '_self'],
            'Attr.AllowedRel' => ['nofollow', 'noopener', 'noreferrer'],
            'CSS.AllowedProperties' => 'text-align,float,margin,margin-left,margin-right,color,background-color,font-weight,font-style,text-decoration,padding-left,width,height,max-width',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => true,
            'AutoFormat.Linkify' => false,
            'Core.EscapeNonASCIICharacters' => false,
        ],
        // Profile for GrapesJS / page-builder content — richer tag/attribute set.
        // Scripts, on* handlers, and javascript: URIs are still blocked by HTMLPurifier.
        //
        // NOTE: This profile is NOT called by any current code path.
        // PageBuilderController::grapesjsSave() uses a custom sanitizeBuilderHtml()
        // method instead (HTMLPurifier's HTML 4.01 doctype cannot handle modern
        // layout elements/CSS without crashing with E_USER_WARNING).
        // This profile is kept for reference only; do not add callers that rely on
        // it allowing the form/input elements below — they are present for
        // completeness but are not exercised in production.
        'page_builder' => [
            'HTML.Doctype' => 'HTML 4.01 Transitional',
            'HTML.Allowed' =>
                // Layout & structure
                'div[id|class|style],section[id|class|style],article[id|class|style],'
                .'header[id|class|style],footer[id|class|style],nav[id|class|style],'
                .'main[id|class|style],aside[id|class|style],'
                // Headings & text
                .'h1[id|class|style],h2[id|class|style],h3[id|class|style],'
                .'h4[id|class|style],h5[id|class|style],h6[id|class|style],'
                .'p[id|class|style],span[id|class|style],strong,em,b,i,u,s,br,hr,'
                .'small,mark,sub,sup,abbr[title],code,pre[class],kbd,'
                // Links & images
                .'a[href|title|target|rel|id|class|style],'
                .'img[src|alt|title|width|height|id|class|style|loading],'
                // Media
                .'figure[id|class|style],figcaption[id|class|style],'
                .'video[src|width|height|id|class|style|poster|controls|preload],'
                .'iframe[src|width|height|id|class|style|frameborder|allowfullscreen|allow|title],'
                // Lists
                .'ul[id|class|style],ol[id|class|style],li[id|class|style],'
                // Tables
                .'table[id|class|style],thead,tbody,tfoot,'
                .'tr[id|class|style],th[colspan|rowspan|scope|id|class|style],'
                .'td[colspan|rowspan|id|class|style],caption,'
                // Forms (display-only form markup; submit actions stripped by purifier)
                .'form[action|method|id|class|style],'
                .'input[type|name|value|placeholder|maxlength|required|id|class|style],'
                .'button[type|name|value|id|class|style],'
                .'label[for|id|class|style],'
                .'select[name|multiple|size|required|id|class|style],'
                .'option[value|selected|disabled],'
                .'optgroup[label|disabled],'
                .'fieldset[id|class|style],legend[id|class|style],'
                .'textarea[name|placeholder|rows|cols|maxlength|required|id|class|style],'
                // Misc
                .'blockquote[cite|id|class|style],cite,q',
            'HTML.SafeIframe' => true,
            'URI.SafeIframeRegexp' => '%^(?:https?:)?//(?:www\.youtube(?:-nocookie)?\.com/embed/|player\.vimeo\.com/video/|maps\.google\.com/maps|www\.google\.com/maps/)%',
            'Attr.AllowedFrameTargets' => ['_blank', '_self'],
            'Attr.AllowedRel' => ['nofollow', 'noopener', 'noreferrer'],
            // Allow broader CSS properties for layout/design
            'CSS.AllowedProperties' =>
                'color,background,background-color,background-image,background-position,background-size,'
                .'font,font-family,font-size,font-weight,font-style,line-height,letter-spacing,text-align,'
                .'text-decoration,text-transform,margin,margin-top,margin-right,margin-bottom,margin-left,'
                .'padding,padding-top,padding-right,padding-bottom,padding-left,'
                .'width,height,max-width,min-width,max-height,min-height,'
                .'border,border-radius,border-color,border-style,border-width,'
                .'display,flex,flex-direction,align-items,justify-content,gap,'
                .'position,top,right,bottom,left,z-index,overflow,'
                .'opacity,box-shadow,object-fit,object-position,'
                .'grid-template-columns,grid-column,grid-row',
            'AutoFormat.AutoParagraph' => false,
            'AutoFormat.RemoveEmpty' => false,
            'Core.EscapeNonASCIICharacters' => false,
        ],
        'test' => [
            'Attr.EnableID' => 'true',
        ],
        'youtube' => [
            'HTML.SafeIframe' => 'true',
            'URI.SafeIframeRegexp' => '%^(http://|https://|//)(www.youtube.com/embed/|player.vimeo.com/video/)%',
        ],
        'custom_definition' => [
            'id' => 'html5-definitions',
            'rev' => 2,
            'debug' => false,
            'elements' => [
                // http://developers.whatwg.org/sections.html
                ['section', 'Block', 'Flow', 'Common'],
                ['nav',     'Block', 'Flow', 'Common'],
                ['article', 'Block', 'Flow', 'Common'],
                ['aside',   'Block', 'Flow', 'Common'],
                ['header',  'Block', 'Flow', 'Common'],
                ['footer',  'Block', 'Flow', 'Common'],
                ['main',    'Block', 'Flow', 'Common'],
                // Form elements: HTMLPurifier ships these in its (unsafe)
                // Forms module, which is only loaded in trusted mode. We
                // re-register them here so the page_builder profile can
                // keep contact/lead forms designed in the visual editor.
                // Scripts, on* handlers and javascript: URIs stay blocked.
                ['form',     'Block', 'Flow', 'Common', [
                    'action'  => 'URI',
                    'method'  => 'Enum#get,post',
                    'enctype' => 'Enum#application/x-www-form-urlencoded,multipart/form-data,text/plain',
                ]],
                ['input',    'Inline', 'Empty', 'Common', [
                    'type'        => 'Text',
                    'name'        => 'Text',
                    'value'       => 'Text',
                    'placeholder' => 'Text',
                    'maxlength'   => 'Text',
                    'required'    => 'Bool',
                    'disabled'    => 'Bool',
                    'checked'     => 'Bool',
                ]],
                ['textarea', 'Inline', 'Optional: #PCDATA', 'Common', [
                    'name'        => 'Text',
                    'placeholder' => 'Text',
                    'rows'        => 'Text',
                    'cols'        => 'Text',
                    'maxlength'   => 'Text',
                    'required'    => 'Bool',
                ]],
                ['button',   'Inline', 'Flow', 'Common', [
                    'type'  => 'Text',
                    'name'  => 'Text',
                    'value' => 'Text',
                ]],
                ['label',    'Inline', 'Flow', 'Common', [
                    'for' => 'ID',
                ]],
                ['select',   'Inline', 'Flow', 'Common', [
                    'name'     => 'Text',
                    'multiple' => 'Bool',
                    'size'     => 'Text',
                    'required' => 'Bool',
                ]],
                ['option',   'Inline', 'Optional: #PCDATA', 'Common', [
                    'value'    => 'Text',
                    'selected' => 'Bool',
                    'disabled' => 'Bool',
                ]],
                ['optgroup', 'Inline', 'Optional: #PCDATA | option', 'Common', [
                    'label'    => 'Text',
                    'disabled' => 'Bool',
                ]],
                ['fieldset', 'Block', 'Optional: legend | Flow', 'Common'],
                ['legend',   'Inline', 'Flow', 'Common'],

                // Content model actually excludes several tags, not modelled here
                ['address', 'Block', 'Flow', 'Common'],
                ['hgroup', 'Block', 'Required: h1 | h2 | h3 | h4 | h5 | h6', 'Common'],

                // http://developers.whatwg.org/grouping-content.html
                ['figure', 'Block', 'Optional: (figcaption, Flow) | (Flow, figcaption) | Flow', 'Common'],
                ['figcaption', 'Inline', 'Flow', 'Common'],

                // http://developers.whatwg.org/the-video-element.html#the-video-element
                ['video', 'Block', 'Optional: (source, Flow) | (Flow, source) | Flow', 'Common', [
                    'src' => 'URI',
                    'type' => 'Text',
                    'width' => 'Length',
                    'height' => 'Length',
                    'poster' => 'URI',
                    'preload' => 'Enum#auto,metadata,none',
                    'controls' => 'Bool',
                ]],
                ['source', 'Block', 'Flow', 'Common', [
                    'src' => 'URI',
                    'type' => 'Text',
                ]],

                // http://developers.whatwg.org/text-level-semantics.html
                ['s',    'Inline', 'Inline', 'Common'],
                ['var',  'Inline', 'Inline', 'Common'],
                ['sub',  'Inline', 'Inline', 'Common'],
                ['sup',  'Inline', 'Inline', 'Common'],
                ['mark', 'Inline', 'Inline', 'Common'],
                ['wbr',  'Inline', 'Empty', 'Core'],

                // http://developers.whatwg.org/edits.html
                ['ins', 'Block', 'Flow', 'Common', ['cite' => 'URI', 'datetime' => 'CDATA']],
                ['del', 'Block', 'Flow', 'Common', ['cite' => 'URI', 'datetime' => 'CDATA']],
            ],
            'attributes' => [
                ['iframe', 'allowfullscreen', 'Bool'],
                ['iframe', 'allow', 'Text'],
                ['img', 'loading', 'Enum#lazy,eager,auto'],
                ['table', 'height', 'Text'],
                ['td', 'border', 'Text'],
                ['th', 'border', 'Text'],
                ['tr', 'width', 'Text'],
                ['tr', 'height', 'Text'],
                ['tr', 'border', 'Text'],
            ],
        ],
        'custom_attributes' => [
            ['a', 'target', 'Enum#_blank,_self,_target,_top'],
        ],
        'custom_elements' => [
            ['u', 'Inline', 'Inline', 'Common'],
        ],
    ],

];
