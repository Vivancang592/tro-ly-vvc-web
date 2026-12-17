<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    /**
     * robots.txt động: luôn chặn đúng đường dẫn quản trị hiện tại và trỏ tới sitemap.
     */
    public function index(): Response
    {
        $disallowed = array_unique([
            '/go/',
            '/app/',
            '/api/',
            '/'.Setting::adminPath(),
        ]);

        $lines = ['User-agent: *', 'Allow: /'];

        foreach ($disallowed as $path) {
            $lines[] = 'Disallow: '.$path;
        }

        $lines[] = '';
        $lines[] = 'Sitemap: '.url('/sitemap.xml');

        return response(implode("\n", $lines)."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
