<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Nội dung bài viết')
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
                        Select::make('category_id')
                            ->label('Chuyên mục')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Tên chuyên mục')
                                    ->required()
                                    ->maxLength(100)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                                TextInput::make('slug')
                                    ->label('Đường dẫn')
                                    ->required()
                                    ->maxLength(120)
                                    ->unique(ignoreRecord: true),
                            ]),
                        Textarea::make('excerpt')
                            ->label('Mô tả ngắn')
                            ->rows(3)
                            ->maxLength(300)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Ảnh và SEO')
                    ->schema([
                        FileUpload::make('cover_path')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->disk('public')
                            ->directory('covers')
                            ->maxSize(2048)
                            ->columnSpanFull(),
                        TextInput::make('seo_title')
                            ->label('Tiêu đề SEO')
                            ->maxLength(70),
                        TextInput::make('seo_description')
                            ->label('Mô tả SEO')
                            ->maxLength(170),
                    ])
                    ->columns(2),
                Section::make('Xuất bản')
                    ->schema([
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
