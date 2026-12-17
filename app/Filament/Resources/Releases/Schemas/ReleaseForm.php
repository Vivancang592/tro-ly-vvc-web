<?php

namespace App\Filament\Resources\Releases\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReleaseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin phiên bản')
                    ->schema([
                        TextInput::make('version')
                            ->label('Phiên bản')
                            ->placeholder('1.0.0')
                            ->required()
                            ->maxLength(20)
                            ->unique(ignoreRecord: true),
                        TextInput::make('title')
                            ->label('Tiêu đề')
                            ->maxLength(150),
                        Textarea::make('notes')
                            ->label('Ghi chú phát hành')
                            ->rows(6)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('File cài đặt')
                    ->schema([
                        FileUpload::make('file_path')
                            ->label('File cài đặt')
                            ->disk('local')
                            ->directory('releases')
                            ->maxSize(512000)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Dung lượng và mã SHA-256 được tính tự động sau khi lưu. Giới hạn tải lên phụ thuộc upload_max_filesize và post_max_size của PHP.')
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
                            ->label('Hệ điều hành tối thiểu')
                            ->default('Windows 10 trở lên')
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
