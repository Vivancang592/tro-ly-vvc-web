<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin sản phẩm')
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên sản phẩm')
                            ->required()
                            ->maxLength(150)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, string $operation) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Đường dẫn')
                            ->required()
                            ->maxLength(170)
                            ->unique(ignoreRecord: true)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Dùng trong liên kết /go/{đường-dẫn}.'),
                        Select::make('type')
                            ->label('Loại sản phẩm')
                            ->required()
                            ->default(Product::TYPE_RETAIL)
                            ->options(Product::TYPE_LABELS)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Sỉ là bán buôn theo số lượng lớn, bán lẻ là bán cho khách lẻ.'),
                        TextInput::make('group')
                            ->label('Nhóm')
                            ->required()
                            ->maxLength(100)
                            ->datalist(fn (): array => Product::query()
                                ->distinct()
                                ->orderBy('group')
                                ->pluck('group')
                                ->all())
                            ->hintIcon('heroicon-o-question-mark-circle', 'Ví dụ: Máy in, Thiết bị văn phòng.'),
                        TextInput::make('price_text')
                            ->label('Giá tham khảo (chữ hiển thị)')
                            ->maxLength(60)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Ví dụ: 2.490.000đ.'),
                        TextInput::make('unit')
                            ->label('Đơn vị tính')
                            ->maxLength(30)
                            ->datalist(['Gói', 'Thùng', 'Kg', 'Cái', 'Hộp', 'Chai', 'Bộ', 'Túi'])
                            ->hintIcon('heroicon-o-question-mark-circle', 'Cho người dùng biết mặt hàng tính theo đơn vị nào. Ví dụ: Gói, Thùng, Kg.'),
                        Select::make('source')
                            ->label('Nhãn nguồn hàng')
                            ->required()
                            ->default(Product::SOURCE_MARKETING)
                            ->options(Product::SOURCE_LABELS)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Tiếp thị: sản phẩm chọn ngẫu nhiên trên sàn. Đối tác: sản phẩm đã được Trợ Lý Vvc kiểm tra, dùng thử. Shop Vvc: sản phẩm do shop Trợ Lý Vvc đăng bán.'),
                        Select::make('platform')
                            ->label('Sàn')
                            ->required()
                            ->default('other')
                            ->options([
                                'shopee' => 'Shopee',
                                'lazada' => 'Lazada',
                                'tiktok' => 'TikTok Shop',
                                'other' => 'Cửa hàng khác',
                            ]),
                        Select::make('province')
                            ->label('Tỉnh/thành')
                            ->searchable()
                            ->options(fn (): array => array_combine(Product::PROVINCES, Product::PROVINCES))
                            ->hintIcon('heroicon-o-question-mark-circle', 'Dùng cho bộ lọc theo tỉnh/thành ở trang ưu đãi. Để trống nếu không xác định.'),
                        Textarea::make('description')
                            ->label('Mô tả ngắn')
                            ->rows(3)
                            ->maxLength(300)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Ảnh sản phẩm')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Liên kết tiếp thị')
                    ->schema([
                        Textarea::make('affiliate_url')
                            ->label('Liên kết tiếp thị')
                            ->required()
                            ->rows(2)
                            ->rules(['url', 'starts_with:https://'])
                            ->validationMessages([
                                'url' => 'Liên kết không hợp lệ.',
                                'starts_with' => 'Liên kết phải bắt đầu bằng https://',
                            ])
                            ->hintIcon('heroicon-o-question-mark-circle', 'Bắt buộc bắt đầu bằng https://. Liên kết http:// sẽ bị từ chối.')
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Thứ tự')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Số nhỏ hiện trước.'),
                        Toggle::make('is_active')
                            ->label('Đang hiển thị')
                            ->default(true),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
