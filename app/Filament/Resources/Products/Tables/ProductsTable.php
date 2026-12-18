<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Ảnh')
                    ->disk('public')
                    ->height(40)
                    ->width(40),
                TextColumn::make('name')
                    ->label('Tên sản phẩm')
                    ->searchable()
                    ->sortable()
                    ->limit(50),
                TextColumn::make('group')
                    ->label('Nhóm')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type_label')
                    ->label('Loại')
                    ->badge()
                    ->color(fn (Product $record): string => $record->type === Product::TYPE_WHOLESALE ? 'warning' : 'info')
                    ->sortable(['type']),
                TextColumn::make('source_label')
                    ->label('Nguồn hàng')
                    ->badge()
                    ->color(fn (Product $record): string => match ($record->source) {
                        Product::SOURCE_PARTNER => 'success',
                        Product::SOURCE_SHOP => 'primary',
                        default => 'gray',
                    })
                    ->sortable(['source']),
                TextColumn::make('unit')
                    ->label('Đơn vị tính')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('platform_label')
                    ->label('Sàn')
                    ->badge(),
                TextColumn::make('province')
                    ->label('Tỉnh/thành')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('clicks_count')
                    ->label('Lượt bấm')
                    ->counts('clicks')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Đang hiển thị')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Thứ tự')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Loại sản phẩm')
                    ->options(Product::TYPE_LABELS),
                SelectFilter::make('source')
                    ->label('Nguồn hàng')
                    ->options(Product::SOURCE_LABELS),
                SelectFilter::make('group')
                    ->label('Nhóm')
                    ->options(fn (): array => Product::query()
                        ->distinct()
                        ->orderBy('group')
                        ->pluck('group', 'group')
                        ->all()),
                SelectFilter::make('platform')
                    ->label('Sàn')
                    ->options([
                        'shopee' => 'Shopee',
                        'lazada' => 'Lazada',
                        'tiktok' => 'TikTok Shop',
                        'other' => 'Cửa hàng khác',
                    ]),
                SelectFilter::make('province')
                    ->label('Tỉnh/thành')
                    ->options(fn (): array => Product::query()
                        ->whereNotNull('province')
                        ->distinct()
                        ->orderBy('province')
                        ->pluck('province', 'province')
                        ->all()),
                TernaryFilter::make('is_active')
                    ->label('Đang hiển thị'),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make()->label('Sửa'),
                    DeleteAction::make()->label('Xóa'),
                ])
                    ->label('Thao tác')
                    ->tooltip('Thao tác'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
