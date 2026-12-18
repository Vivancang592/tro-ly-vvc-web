<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ba chuyên mục blog có sẵn (không ghi đè nếu admin đã tạo cùng slug).
     *
     * @var array<int, array{name: string, slug: string, sort_order: int}>
     */
    private array $categories = [
        ['name' => 'Tự tạo VPN2S', 'slug' => 'tu-tao-vpn2s', 'sort_order' => 1],
        ['name' => 'Nhà cung cấp model', 'slug' => 'nha-cung-cap-model', 'sort_order' => 2],
        ['name' => 'Nhà cung cấp VPS', 'slug' => 'nha-cung-cap-vps', 'sort_order' => 3],
    ];

    public function up(): void
    {
        $now = now();

        foreach ($this->categories as $category) {
            if (DB::table('categories')->where('slug', $category['slug'])->exists()) {
                continue;
            }

            DB::table('categories')->insert([
                'name' => $category['name'],
                'slug' => $category['slug'],
                'sort_order' => $category['sort_order'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('categories')
            ->whereIn('slug', array_column($this->categories, 'slug'))
            ->delete();
    }
};
