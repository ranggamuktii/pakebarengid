<?php

namespace App\Filament\Resources\ProductPackages;

use UnitEnum;
use BackedEnum;
use App\Models\ProductPackage;
use App\Filament\Resources\ProductPackages\Pages;
use App\Filament\Resources\ProductPackages\Schemas\ProductPackageForm;
use App\Filament\Resources\ProductPackages\Tables\ProductPackagesTable;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;


class ProductPackageResource extends Resource
{
    protected static ?string $model = ProductPackage::class;
    protected static UnitEnum|string|null $navigationGroup = 'Product';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $slug = 'product-packages';
    protected static ?string $navigationLabel = 'Paket Produk';
    protected static ?int    $navigationSort  = 5;


    public static function form(Schema $schema): Schema
    {
        return ProductPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductPackagesTable::table($table);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListProductPackages::route('/'),
            'create' => Pages\CreateProductPackage::route('/create'),
            'edit'   => Pages\EditProductPackage::route('/{record}/edit'),
        ];
    }
}
