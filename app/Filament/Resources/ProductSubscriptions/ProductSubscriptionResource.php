<?php

namespace App\Filament\Resources\ProductSubscriptions;

use App\Filament\Resources\ProductSubscriptions\Pages\CreateProductSubscription;
use App\Filament\Resources\ProductSubscriptions\Pages\EditProductSubscription;
use App\Filament\Resources\ProductSubscriptions\Pages\ListProductSubscriptions;
use App\Filament\Resources\ProductSubscriptions\Schemas\ProductSubscriptionForm;
use App\Filament\Resources\ProductSubscriptions\Tables\ProductSubscriptionsTable;
use App\Models\ProductSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class ProductSubscriptionResource extends Resource
{
    protected static ?string $model = ProductSubscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static UnitEnum|string|null $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Langganan Produk';
    protected static ?int    $navigationSort  = 3;

    public static function getNavigationBadge(): ?string
    {
        return (string) ProductSubscription::where('is_paid', false)->count();
    }

    public static function form(Schema $schema): Schema
    {
        return ProductSubscriptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductSubscriptionsTable::configure($table);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'user:id,name,email',
                'product:id,name,photo',
            ]);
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
            'index' => ListProductSubscriptions::route('/'),
            'create' => CreateProductSubscription::route('/create'),
            'edit' => EditProductSubscription::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
