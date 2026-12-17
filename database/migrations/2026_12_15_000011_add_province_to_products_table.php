<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tỉnh/thành của cửa hàng bán sản phẩm, dùng cho bộ lọc ở trang ưu đãi.
            $table->string('province', 60)->nullable()->after('platform');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('province');
        });
    }
};
