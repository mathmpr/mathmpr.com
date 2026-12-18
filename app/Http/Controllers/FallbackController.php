<?php

namespace App\Http\Controllers;

class FallbackController extends Controller
{
    public function handle()
    {
        return response()->view('web.404', [], 404)->header('X-Robots-Tag', 'noindex, follow');
    }
}
