<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Release extends Model
{
    public const TYPE_APP = 'app';

    public const TYPE_EXTENSION = 'extension';

    public const TYPE_GPU = 'gpu';

    /** @var array<string, string> */
    public const TYPE_LABELS = [
        self::TYPE_APP => 'Ứng dụng Windows',
        self::TYPE_EXTENSION => 'Extension trình duyệt',
        self::TYPE_GPU => 'Gói GPU',
    ];

    protected $fillable = [
        'type',
        'version',
        'title',
        'notes',
        'file_path',
        'file_size',
        'sha256',
        'min_os',
        'is_published',
        'published_at',
    ];

    protected $attributes = [
        'type' => self::TYPE_APP,
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Release $release) {
            if ($release->is_published && ! $release->published_at) {
                $release->published_at = now();
            }

            if (! $release->file_path) {
                return;
            }

            $disk = Storage::disk('local');

            if (! $disk->exists($release->file_path)) {
                return;
            }

            $currentSize = $disk->size($release->file_path);

            // Tính lại khi đổi file, thiếu mã băm hoặc file bị thay bằng bản khác dung lượng.
            if ($release->isDirty('file_path') || ! $release->sha256 || (int) $release->file_size !== (int) $currentSize) {
                $release->file_size = $currentSize;
                $release->sha256 = hash_file('sha256', $disk->path($release->file_path));
            }
        });
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public static function latestPublished(string $type = self::TYPE_APP): ?self
    {
        return static::published()->ofType($type)->orderByDesc('published_at')->first();
    }

    public function getSizeMbAttribute(): string
    {
        return number_format($this->file_size / 1048576, 1, ',', '.');
    }
}
