<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class DealController extends Controller
{
    /**
     * Trang ưu đãi công khai (bố cục kiểu sàn thương mại điện tử).
     */
    public function index(): View
    {
        return view('deals.index', $this->pageData(false));
    }

    /**
     * Bản nhúng dùng trong web view của ứng dụng — dùng chung giao diện với trang web.
     */
    public function embed(): View
    {
        return view('deals.index', $this->pageData(true));
    }

    /**
     * Dữ liệu dùng chung cho trang /uu-dai và /app/uu-dai.
     *
     * @return array<string, mixed>
     */
    private function pageData(bool $embed): array
    {
        $products = Product::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return [
            'embed' => $embed,
            'products' => $products,
            'groups' => $products->pluck('group')->filter()->unique()->sort()->values(),
            'provinces' => $products->pluck('province')->filter()->unique()->sort()->values(),
            'types' => collect([Product::TYPE_RETAIL, Product::TYPE_WHOLESALE])
                ->filter(fn (string $type): bool => $products->where('type', $type)->isNotEmpty())
                ->values(),
        ];
    }
}
