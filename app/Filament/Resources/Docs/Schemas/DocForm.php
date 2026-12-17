<?php

namespace App\Filament\Resources\Docs\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DocForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Nội dung tài liệu')
                    ->schema([
                        TextInput::make('title')
                            ->label('Tiêu đề')
                            ->required()
                            ->maxLength(200)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, $state, callable $set) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Đường dẫn')
                            ->required()
                            ->maxLength(220)
                            ->unique(ignoreRecord: true),
                        TextInput::make('section')
                            ->label('Nhóm')
                            ->required()
                            ->maxLength(100)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Ví dụ: Bắt đầu, Sử dụng, Xử lý sự cố.'),
                        TextInput::make('sort_order')
                            ->label('Thứ tự')
                            ->numeric()
                            ->default(0),
                        RichEditor::make('content')
                            ->label('Nội dung')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Xuất bản')
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Xuất bản'),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
