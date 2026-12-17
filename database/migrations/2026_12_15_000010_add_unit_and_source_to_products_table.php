<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Đơn vị tính: gói, thùng, kg, cái...
            $table->string('unit', 30)->nullable()->after('price_text');

            // Nhãn nguồn hàng: tiếp thị, đối tác, shop vvc.
            $table->string('source', 20)->default('marketing')->after('unit');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['unit', 'source']);
        });
    }
};
