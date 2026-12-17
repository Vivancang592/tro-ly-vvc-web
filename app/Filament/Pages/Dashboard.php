<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Components\Attributes\Unexposed;
use Illuminate\Contracts\Support\Htmlable;

/**
 * Trang bảng điều khiển của khu vực quản trị.
 *
 * Tiêu đề "Bảng điều khiển" được căn giữa, lời chào người dùng nằm ngay
 * bên dưới tiêu đề thay vì trong một thẻ riêng.
 */
class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Bảng điều khiển';

    /**
     * Gắn lớp nhận diện vào thẻ body để CSS căn giữa riêng trang này.
     *
     * @var array<mixed>
     */
    protected array $extraBodyAttributes = ['class' => 'vvc-dashboard'];

    /**
     * Lời chào hiển thị ngay dưới tiêu đề trang.
     */
    #[Unexposed]
    public function getSubheading(): string | Htmlable | null
    {
        $user = filament()->auth()->user();

        if (! $user) {
            return null;
        }

        return 'Xin chào ' . filament()->getUserName($user);
    }
}
