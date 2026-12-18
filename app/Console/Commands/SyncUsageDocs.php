<?php

namespace App\Console\Commands;

use App\Models\Doc;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SyncUsageDocs extends Command
{
    protected $signature = 'docs:sync {--unpublish-missing : Ẩn các tài liệu mẫu không còn trong mã nguồn}';

    protected $description = 'Đồng bộ tài liệu hướng dẫn sử dụng có sẵn trong mã nguồn vào bảng docs';

    /**
     * Danh sách tài liệu mẫu: slug (cũng là tên tệp .md), tiêu đề, nhóm, thứ tự.
     *
     * @var array<int, array{slug: string, title: string, section: string, sort_order: int}>
     */
    public const DOCS = [
        [
            'slug' => 'cai-dat-tro-ly-vvc',
            'title' => 'Cài đặt Trợ Lý Vvc trên Windows',
            'section' => 'Bắt đầu',
            'sort_order' => 1,
        ],
        [
            'slug' => 'cai-extension-trinh-duyet',
            'title' => 'Cài extension trình duyệt Chrome / Edge',
            'section' => 'Bắt đầu',
            'sort_order' => 2,
        ],
        [
            'slug' => 'nhap-khoa-api-va-ket-noi',
            'title' => 'Nhập khóa API và kết nối model',
            'section' => 'Bắt đầu',
            'sort_order' => 3,
        ],
        [
            'slug' => 'tro-chuyen-va-dinh-kem',
            'title' => 'Trò chuyện, đính kèm ảnh/tệp và skill',
            'section' => 'Sử dụng',
            'sort_order' => 1,
        ],
        [
            'slug' => 'quan-ly-bai-viet-va-meta',
            'title' => 'Quản lý bài viết, tạo ảnh và gửi Meta',
            'section' => 'Sử dụng',
            'sort_order' => 2,
        ],
        [
            'slug' => 'tao-anh-va-video',
            'title' => 'Tạo ảnh và video theo cảnh',
            'section' => 'Sử dụng',
            'sort_order' => 3,
        ],
        [
            'slug' => 'tao-giong-doc-vieneu',
            'title' => 'Tạo giọng đọc VieNeu (CPU/GPU, clone, hội thoại, SRT)',
            'section' => 'Sử dụng',
            'sort_order' => 4,
        ],
        [
            'slug' => 'quan-ly-ban-hang',
            'title' => 'Quản lý bán hàng',
            'section' => 'Sử dụng',
            'sort_order' => 5,
        ],
        [
            'slug' => 'ssh-vps-terminal-sftp',
            'title' => 'SSH / VPS: kết nối, Terminal và quản lý tệp',
            'section' => 'Sử dụng',
            'sort_order' => 6,
        ],
        [
            'slug' => 'cai-dat-chung-va-cap-nhat',
            'title' => 'Cài đặt chung, cập nhật và tài liệu',
            'section' => 'Sử dụng',
            'sort_order' => 7,
        ],
        [
            'slug' => 'xu-ly-su-co-va-quyen-rieng-tu',
            'title' => 'Xử lý sự cố, an toàn và quyền riêng tư',
            'section' => 'Hỗ trợ',
            'sort_order' => 1,
        ],
    ];

    public function handle(): int
    {
        $base = resource_path('usage-docs');
        $synced = 0;

        foreach (self::DOCS as $item) {
            $path = $base.DIRECTORY_SEPARATOR.$item['slug'].'.md';
            if (! is_file($path)) {
                $this->warn("Thiếu tệp tài liệu: {$path}");

                continue;
            }

            $markdown = (string) file_get_contents($path);
            // Trang chi tiết đã hiển thị tiêu đề bài; bỏ dòng H1 đầu tệp để không lặp tiêu đề.
            $markdown = preg_replace('/\A\s*#\s+[^\n]+\n+/u', '', $markdown) ?? $markdown;
            $html = Str::markdown($markdown, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);

            Doc::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'section' => $item['section'],
                    'sort_order' => $item['sort_order'],
                    'content' => $html,
                    'is_published' => true,
                ],
            );
            $synced++;
        }

        if ($this->option('unpublish-missing')) {
            $slugs = array_column(self::DOCS, 'slug');
            $hidden = Doc::query()
                ->whereNotIn('slug', $slugs)
                ->where('is_published', true)
                ->update(['is_published' => false]);
            if ($hidden > 0) {
                $this->info("Đã ẩn {$hidden} tài liệu không còn trong mã nguồn.");
            }
        }

        $this->info("Đã đồng bộ {$synced} tài liệu hướng dẫn sử dụng.");

        return self::SUCCESS;
    }
}
