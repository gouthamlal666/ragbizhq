<?php

namespace App\Http\Middleware;

use App\Models\SeoPage;
use App\Support\PageBuilder;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Adds what was made in the admin page builder to the public pages: text and image edits, extra sections, order, removed sections and styles. */
class ApplyPageBuilder
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->is('admin', 'admin/*', 'livewire*') || ! $response instanceof Response || $response->getStatusCode() !== 200
            || ! str_contains((string) $response->headers->get('Content-Type', 'text/html'), 'html')) {
            return $response;
        }

        $page = SeoPage::forPath($request->path());
        if (! $page) {
            return $response;
        }

        $preview = $request->has('builder') && (bool) $request->user()?->is_admin;
        $content = $page->builderContent($preview);
        $html = (string) $response->getContent();

        if (! $page->isCustom()) {
            $html = PageBuilder::applyOverrides($html, $content['overrides']);
            $sections = PageBuilder::clean($content['sections']);
            $render = fn (array $section) => view('builder.sections', ['sections' => [$section], 'preview' => $preview])->render();

            // Pages that only had text or photo edits, or extra sections in the default place, keep their original markup.
            if ($preview || $content['order'] || $content['hidden'] || $content['styles']) {
                $html = PageBuilder::compose($html, $content, $sections, $render, $preview);
            } elseif ($sections) {
                $html = PageBuilder::injectSections($html, implode('', array_map($render, $sections)));
            }
        }

        if ($css = PageBuilder::styleCss((array) $content['styles'])) {
            $html = str_ireplace('</head>', '<style id="builder-styles">'.$css.'</style></head>', $html);
        }

        if ($preview) {
            $html = str_ireplace('</body>', view('builder.preview-script', ['custom' => $page->isCustom()])->render().'</body>', $html);
            $response->headers->set('Cache-Control', 'no-store');
        }

        return $response->setContent($html);
    }
}
