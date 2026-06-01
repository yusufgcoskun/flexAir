<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use App\Models\Page;

class SitemapController extends Controller
{
    public function index(): Response
    {
        // Sadece aktif olan dinamik sayfaları çekiyoruz
        $pages = Page::where('is_active', true)->latest()->get();

        return response()->view('sitemap', [
            'pages' => $pages
        ])->header('Content-Type', 'text/xml'); 
        // Tarayıcıya ve Google'a bunun bir HTML değil, XML olduğunu söylüyoruz.
    }
}
