<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('releases', function (Blueprint $table) {
            $table->string('type', 20)->default('app')->after('version');
        });

        // MySQL: cho phép trùng số phiên bản giữa app và extension.
        // SQLite không hỗ trợ drop unique constraint trực tiếp nên giữ nguyên index cũ.
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            Schema::table('releases', function (Blueprint $table) {
                $table->dropUnique(['version']);
                $table->unique(['type', 'version']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            Schema::table('releases', function (Blueprint $table) {
                $table->dropUnique(['type', 'version']);
                $table->unique(['version']);
            });
        }

        Schema::table('releases', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
