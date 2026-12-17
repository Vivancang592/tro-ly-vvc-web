<?php

namespace App\Http\Controllers;

use App\Models\Click;
use App\Models\Product;
use App\Support\IpHash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GoController extends Controller
{
    /**
     * Ghi nhận lượt bấm rồi chuyển hướng tới liên kết tiếp thị.
     */
    public function show(Product $product, Request $request): RedirectResponse
    {
        abort_unless($product->is_active, 404);
        abort_unless(str_starts_with((string) $product->affiliate_url, 'https://'), 404);

        $source = $request->query('src') === 'app' ? 'app' : 'web';

        Click::create([
            'product_id' => $product->getKey(),
            'source' => $source,
            'ip_hash' => IpHash::make((string) $request->ip()),
            'referer' => mb_substr((string) $request->headers->get('referer'), 0, 255),
        ]);

        return redirect()
            ->away($product->affiliate_url, 302)
            ->header('X-Robots-Tag', 'noindex');
    }
}
