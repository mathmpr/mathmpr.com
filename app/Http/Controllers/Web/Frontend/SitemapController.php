<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Node;
use App\Support\Seo;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $entries = [];
        foreach (['', '/deep'] as $path) {
            $alternates = [];
            foreach (config('app.available_locales') as $locale) {
                $alternates[$locale] = Seo::url($locale.$path);
            }
            foreach ($alternates as $url) {
                $entries[] = ['url' => $url, 'alternates' => $alternates, 'modified' => null];
            }
        }
        foreach (Node::orderBy('id')->lazy(100) as $node) {
            $alternates = Seo::articleUrls($node);
            foreach ($alternates as $url) {
                $entries[] = ['url' => $url, 'alternates' => $alternates, 'modified' => $node->updated_at?->toAtomString()];
            }
        }
        return response()->view('web.frontend.sitemap', compact('entries'))->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
