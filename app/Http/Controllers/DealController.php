<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DealController extends Controller
{
    /**
     * Trang ưu đãi công khai (bố cục kiểu sàn thương mại điện tử).
     */
    public function index(): View
    {
        $products = Product::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('deals.index', [
            'products' => $products,
            'groups' => $products->pluck('group')->filter()->unique()->sort()->values(),
            'provinces' => $products->pluck('province')->filter()->unique()->sort()->values(),
            'types' => collect([Product::TYPE_RETAIL, Product::TYPE_WHOLESALE])
                ->filter(fn (string $type): bool => $products->where('type', $type)->isNotEmpty())
                ->values(),
        ]);
    }

    /**
     * Bản gọn dùng trong web view của ứng dụng.
     */
    public function embed(): View
    {
        return view('app.deals', [
            'dealsByType' => $this->dealsByType(),
            'embed' => true,
        ]);
    }

    /**
     * Sản phẩm đang hoạt động, nhóm theo loại (sỉ / bán lẻ) rồi tới `group`.
     *
     * @return Collection<string, Collection<string, Collection<int, Product>>>
     */
    private function dealsByType(): Collection
    {
        $products = Product::active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return collect(Product::TYPE_LABELS)
            ->mapWithKeys(fn (string $label, string $type): array => [
                $label => $products->where('type', $type)->groupBy('group'),
            ])
            ->filter(fn (Collection $groups): bool => $groups->isNotEmpty());
    }
}
