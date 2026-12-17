<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    /**
     * Các khóa được phép dùng, đúng theo rules/03.
     */
    public const KEYS = [
        'name',
        'admin_path',
        'min_supported_version',
        'banner_text',
        'email',
        'zalo',
        'facebook',
        'seo_default_description',
        'bank_bin',
        'bank_account_number',
        'bank_account_name',
        'bank_transfer_note',
    ];

    public const DEFAULT_ADMIN_PATH = 'admin';

    /**
     * Các đường dẫn đã dùng cho trang/asset công khai nên không được trùng.
     *
     * @var array<int, string>
     */
    public const RESERVED_ADMIN_PATHS = [
        'api', 'app', 'assets', 'blog', 'build', 'chinh-sach', 'css', 'dieu-khoan',
        'docs', 'favicon.ico', 'fonts', 'go', 'index.php', 'js', 'lien-he', 'livewire',
        'robots.txt', 'storage', 'tai', 'tai-ve', 'up', 'uu-dai', 'vendor',
    ];

    /**
     * Chuẩn hóa đường dẫn quản trị; trả về null nếu không hợp lệ.
     */
    public static function normalizeAdminPath(?string $path): ?string
    {
        $path = strtolower(trim((string) $path, " \t\n\r\0\x0B/"));

        if (! preg_match('/^[a-z0-9](?:[a-z0-9-]{1,28}[a-z0-9])$/', $path)) {
            return null;
        }

        if (in_array($path, self::RESERVED_ADMIN_PATHS, true)) {
            return null;
        }

        return $path;
    }

    /**
     * Đường dẫn quản trị đang dùng, luôn an toàn để đưa vào Panel::path().
     */
    public static function adminPath(): string
    {
        try {
            $path = self::normalizeAdminPath(static::get('admin_path'));
        } catch (\Throwable $e) {
            $path = null;
        }

        return $path ?? self::DEFAULT_ADMIN_PATH;
    }

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Toàn bộ cài đặt, cache vĩnh viễn cho tới khi có thay đổi.
     *
     * @return array<string, string|null>
     */
    public static function allValues(): array
    {
        return Cache::rememberForever('settings.all', function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    /**
     * Lấy một giá trị: ưu tiên bảng settings, rồi config('site.*'), rồi mặc định.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::allValues()[$key] ?? null;

        if ($value !== null && $value !== '') {
            return $value;
        }

        $fallback = config('site.'.$key);

        if ($fallback !== null && $fallback !== '') {
            return $fallback;
        }

        return $default;
    }

    /**
     * Lưu một giá trị và xóa cache.
     */
    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value === '' ? null : $value],
        );

        Cache::forget('settings.all');
    }

    /**
     * Lưu nhiều giá trị cùng lúc.
     *
     * @param  array<string, string|null>  $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value === '' ? null : $value],
            );
        }

        Cache::forget('settings.all');
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings.all'));
        static::deleted(fn () => Cache::forget('settings.all'));
    }
}
