<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    public const TYPE_WHOLESALE = 'wholesale';

    public const TYPE_RETAIL = 'retail';

    /**
     * Nhãn hiển thị cho từng loại sản phẩm.
     *
     * @var array<string, string>
     */
    public const TYPE_LABELS = [
        self::TYPE_WHOLESALE => 'Sỉ',
        self::TYPE_RETAIL => 'Bán lẻ',
    ];

    public const SOURCE_MARKETING = 'marketing';

    public const SOURCE_PARTNER = 'partner';

    public const SOURCE_SHOP = 'shop';

    /**
     * Nhãn nguồn hàng hiển thị cho người dùng.
     *
     * @var array<string, string>
     */
    public const SOURCE_LABELS = [
        self::SOURCE_MARKETING => 'Tiếp thị',
        self::SOURCE_PARTNER => 'Đối tác',
        self::SOURCE_SHOP => 'Shop Vvc',
    ];

    /**
     * Giải thích ngắn cho từng nhãn nguồn hàng.
     *
     * @var array<string, string>
     */
    public const SOURCE_HINTS = [
        self::SOURCE_MARKETING => 'Sản phẩm được chọn ngẫu nhiên trên sàn, giá và tình trạng do sàn quyết định.',
        self::SOURCE_PARTNER => 'Sản phẩm của đối tác đã được Trợ Lý Vvc kiểm tra và dùng thử trước khi giới thiệu.',
        self::SOURCE_SHOP => 'Sản phẩm do chính shop Trợ Lý Vvc đăng bán.',
    ];

    /**
     * Danh sách tỉnh/thành dùng cho bộ lọc và ô chọn trong quản trị.
     *
     * @var array<int, string>
     */
    public const PROVINCES = [
        'An Giang',
        'Bắc Ninh',
        'Cà Mau',
        'Cao Bằng',
        'Cần Thơ',
        'Đà Nẵng',
        'Đắk Lắk',
        'Điện Biên',
        'Đồng Nai',
        'Đồng Tháp',
        'Gia Lai',
        'Hà Nội',
        'Hà Tĩnh',
        'Hải Phòng',
        'Huế',
        'Hưng Yên',
        'Khánh Hòa',
        'Lai Châu',
        'Lâm Đồng',
        'Lạng Sơn',
        'Lào Cai',
        'Nghệ An',
        'Ninh Bình',
        'Phú Thọ',
        'Quảng Ngãi',
        'Quảng Ninh',
        'Quảng Trị',
        'Sơn La',
        'Tây Ninh',
        'Thái Nguyên',
        'Thanh Hóa',
        'Tp. Hồ Chí Minh',
        'Tuyên Quang',
        'Vĩnh Long',
    ];

    protected $fillable = [
        'name',
        'slug',
        'group',
        'type',
        'description',
        'image_path',
        'price_text',
        'unit',
        'source',
        'platform',
        'province',
        'affiliate_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeOfSource(Builder $query, string $source): Builder
    {
        return $query->where('source', $source);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->type] ?? self::TYPE_LABELS[self::TYPE_RETAIL];
    }

    public function getSourceLabelAttribute(): string
    {
        return self::SOURCE_LABELS[$this->source] ?? self::SOURCE_LABELS[self::SOURCE_MARKETING];
    }

    public function getSourceHintAttribute(): string
    {
        return self::SOURCE_HINTS[$this->source] ?? self::SOURCE_HINTS[self::SOURCE_MARKETING];
    }

    /**
     * Giá kèm đơn vị tính, ví dụ "120.000đ / kg".
     */
    public function getPriceWithUnitAttribute(): ?string
    {
        if (blank($this->price_text)) {
            return null;
        }

        return filled($this->unit)
            ? $this->price_text . ' / ' . $this->unit
            : $this->price_text;
    }

    /**
     * Giá dạng số để lọc và sắp xếp phía trình duyệt.
     * `price_text` là chuỗi tự do nên chỉ lấy các chữ số, ví dụ "2.490.000đ" → 2490000.
     */
    public function getPriceValueAttribute(): ?int
    {
        if (blank($this->price_text)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->price_text);

        return $digits === '' ? null : (int) $digits;
    }

    public function getPlatformLabelAttribute(): string
    {
        return match ($this->platform) {
            'shopee' => 'Shopee',
            'lazada' => 'Lazada',
            'tiktok' => 'TikTok Shop',
            default => 'Cửa hàng',
        };
    }
}
