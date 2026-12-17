<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('releases', function (Blueprint $table) {
            $table->id();
            $table->string('version', 20)->unique();
            $table->string('title', 150)->nullable();
            $table->text('notes')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->char('sha256', 64)->nullable();
            $table->string('min_os', 60)->default('Windows 10 trở lên');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('releases');
    }
};
