<?php

namespace App\Filament\Resources\Releases\Tables;

use App\Models\Release;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ReleasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('type')
                    ->label('Loại')
                    ->formatStateUsing(fn (?string $state): string => Release::TYPE_LABELS[$state] ?? (string) $state)
                    ->badge()
                    ->sortable(),
                TextColumn::make('version')
                    ->label('Phiên bản')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Tiêu đề')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('size_mb')
                    ->label('Dung lượng (MB)')
                    ->suffix(' MB'),
                TextColumn::make('downloads_count')
                    ->label('Lượt tải')
                    ->counts('downloads')
                    ->sortable(),
                IconColumn::make('is_published')
                    ->label('Xuất bản')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Ngày xuất bản')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Loại')
                    ->options(Release::TYPE_LABELS),
                TernaryFilter::make('is_published')
                    ->label('Xuất bản'),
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
