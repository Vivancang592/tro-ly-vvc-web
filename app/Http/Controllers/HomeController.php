<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Product;
use App\Models\Release;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Trang chủ.
     */
    public function index(): View
    {
        return view('pages.home', [
            'latestRelease' => Release::latestPublished(),
            'latestPosts' => Post::published()
                ->with('category:id,name,slug')
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
            'deals' => Product::active()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->limit(4)
                ->get(),
        ]);
    }
}
