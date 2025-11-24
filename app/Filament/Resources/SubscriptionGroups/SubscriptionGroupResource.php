<?php

namespace App\Filament\Resources\SubscriptionGroups;

use App\Filament\Resources\SubscriptionGroups\Pages\CreateSubscriptionGroup;
use App\Filament\Resources\SubscriptionGroups\Pages\EditSubscriptionGroup;
use App\Filament\Resources\SubscriptionGroups\Pages\ListSubscriptionGroups;
use App\Filament\Resources\SubscriptionGroups\Schemas\SubscriptionGroupForm;
use App\Filament\Resources\SubscriptionGroups\Tables\SubscriptionGroupsTable;
use App\Models\SubscriptionGroup;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SubscriptionGroups\RelationManagers\GroupMessagesRelationManager;
use App\Filament\Resources\SubscriptionGroups\RelationManagers\GroupParticipantsRelationManager;

class SubscriptionGroupResource extends Resource
{
    protected static ?string $model = SubscriptionGroup::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Schema $schema): Schema
    {
        return SubscriptionGroupForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubscriptionGroupsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
            GroupMessagesRelationManager::class,
            GroupParticipantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubscriptionGroups::route('/'),
            'create' => CreateSubscriptionGroup::route('/create'),
            'edit' => EditSubscriptionGroup::route('/{record}/edit'),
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
