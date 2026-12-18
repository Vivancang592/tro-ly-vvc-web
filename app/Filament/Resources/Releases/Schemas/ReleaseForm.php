<?php

namespace App\Filament\Resources\Releases\Schemas;

use App\Models\Release;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ReleaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin phiên bản')
                    ->schema([
                        Select::make('type')
                            ->label('Loại phát hành')
                            ->options(Release::TYPE_LABELS)
                            ->default(Release::TYPE_APP)
                            ->required()
                            ->native(false),
                        TextInput::make('version')
                            ->label('Phiên bản')
                            ->placeholder('1.0.0')
                            ->required()
                            ->maxLength(20)
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where(
                                    'type',
                                    $get('type') ?: Release::TYPE_APP,
                                ),
                            ),
                        TextInput::make('title')
                            ->label('Tiêu đề')
                            ->maxLength(150),
                        Textarea::make('notes')
                            ->label('Ghi chú phát hành')
                            ->rows(6)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Tệp phát hành')
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('Tệp phát hành (.exe cho ứng dụng, .zip cho extension / gói GPU)')
                            ->disk('local')
                            ->directory('releases')
                            ->maxSize(4000000)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Ứng dụng Windows: tệp cài đặt .exe. Extension trình duyệt: tệp .zip có manifest.json ở gốc zip. Gói GPU: tệp .zip tạo bởi desktop/packaging/build_gpu_pack.py (torch/transformers/safetensors ở gốc zip). Dung lượng và mã SHA-256 được tính tự động sau khi lưu. Với gói GPU ~3 GB, cần tăng upload_max_filesize, post_max_size và client_max_body_size (Nginx) tương ứng (≥ 4G).')
                            ->columnSpanFull(),
                        TextInput::make('file_size')
                            ->label('Dung lượng (byte)')
                            ->disabled()
                            ->dehydrated(false),
                        TextInput::make('sha256')
                            ->label('Mã SHA-256')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(2),
                Section::make('Xuất bản')
                    ->schema([
                        TextInput::make('min_os')
                            ->label('Hệ điều hành / trình duyệt tối thiểu')
                            ->default('Windows 10 trở lên')
                            ->hintIcon('heroicon-o-question-mark-circle', 'Với extension có thể ghi Chrome/Edge 116+; với gói GPU ghi Windows 10/11 64-bit · NVIDIA CUDA.')
                            ->maxLength(60),
                        Toggle::make('is_published')
                            ->label('Xuất bản'),
                        DateTimePicker::make('published_at')
                            ->label('Ngày xuất bản')
                            ->seconds(false),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
