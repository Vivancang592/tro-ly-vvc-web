<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Filament\Resources\Products\Schemas\ProductForm;
use App\Filament\Resources\Products\Tables\ProductsTable;
use App\Models\Product;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $navigationLabel = 'Sản phẩm liên kết';

    protected static ?string $modelLabel = 'sản phẩm liên kết';

    protected static ?string $pluralModelLabel = 'sản phẩm liên kết';

    protected static string|\UnitEnum|null $navigationGroup = 'Tiếp thị';

    protected static ?int $navigationSort = 1;

    public static function getRecordTitleAttribute(): ?string
    {
        return 'name';
    }

    public static function getTitleCaseModelLabel(): string
    {
        return 'Sản phẩm liên kết';
    }

    public static function getTitleCasePluralModelLabel(): string
    {
        return 'Sản phẩm liên kết';
    }

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
