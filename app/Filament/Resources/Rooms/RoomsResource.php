<?php

namespace App\Filament\Resources\Rooms;

use App\Filament\Resources\Rooms\Pages\CreateRooms;
use App\Filament\Resources\Rooms\Pages\EditRooms;
use App\Filament\Resources\Rooms\Pages\ListRooms;
use App\Filament\Resources\Rooms\Schemas\RoomsForm;
use App\Filament\Resources\Rooms\Tables\RoomsTable;
use App\Models\Rooms;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RoomsResource extends Resource
{
    protected static ?string $model = Rooms::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::HomeModern;

    protected static ?string $navigationLabel = 'Kamar';

    protected static string | UnitEnum | null $navigationGroup = 'Pengaturan Hotel';

    public static function form(Schema $schema): Schema
    {
        return RoomsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoomsTable::configure($table);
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
            'index' => ListRooms::route('/'),
            'create' => CreateRooms::route('/create'),
            'edit' => EditRooms::route('/{record}/edit'),
        ];
    }
}
