<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin chuyên mục')
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên chuyên mục')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, string $operation) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Đường dẫn')
                            ->required()
                            ->maxLength(140)
                            ->unique(ignoreRecord: true)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Phần cuối của đường dẫn, ví dụ: huong-dan-su-dung.'),
                        TextInput::make('sort_order')
                            ->label('Thứ tự')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->hintIcon('heroicon-o-question-mark-circle', 'Số nhỏ hiện trước.'),
                    ])
                    ->columns(2),
            ])
            ->columns(1);
    }
}
