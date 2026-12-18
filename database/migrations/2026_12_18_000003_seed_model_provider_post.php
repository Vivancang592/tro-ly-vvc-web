<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const SLUG = 'noi-lay-khoa-api-cho-cac-nha-cung-cap-model';

    private const CATEGORY_SLUG = 'nha-cung-cap-model';

    public function up(): void
    {
        if (DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }

        $path = resource_path('content/model-provider-links.md');
        if (! is_file($path)) {
            return;
        }

        $markdown = (string) preg_replace('/\A\s*#\s+[^\n]+\n+/u', '', (string) file_get_contents($path));
        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
        $plain = trim((string) preg_replace('/\s+/u', ' ', strip_tags($html)));

        $categoryId = DB::table('categories')->where('slug', self::CATEGORY_SLUG)->value('id');
        if (! $categoryId) {
            $now = now();
            $categoryId = DB::table('categories')->insertGetId([
                'name' => 'Nhà cung cấp model',
                'slug' => self::CATEGORY_SLUG,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $now = now();

        DB::table('posts')->insert([
            'category_id' => $categoryId,
            'title' => 'Nơi lấy khóa API cho các nhà cung cấp model',
            'slug' => self::SLUG,
            'excerpt' => Str::limit($plain, 280),
            'content' => $html,
            'cover_path' => null,
            'seo_title' => Str::limit('Nơi lấy khóa API các nhà cung cấp model — Trợ Lý Vvc', 70, ''),
            'seo_description' => Str::limit(
                'Tổng hợp đường dẫn đăng ký và lấy khóa API OpenAI, Anthropic, Google Gemini, OpenRouter, Groq, KiraAI, Qianwen, Mistral AI, DeepSeek, dịch vụ tra cứu web và Meta.',
                170,
            ),
            'is_published' => true,
            'published_at' => $now,
            'views' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->delete();
    }
};
