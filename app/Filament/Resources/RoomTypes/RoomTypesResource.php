<?php

namespace App\Filament\Resources\RoomTypes;

use App\Filament\Resources\RoomTypes\Pages\CreateRoomTypes;
use App\Filament\Resources\RoomTypes\Pages\EditRoomTypes;
use App\Filament\Resources\RoomTypes\Pages\ListRoomTypes;
use App\Filament\Resources\RoomTypes\Schemas\RoomTypesForm;
use App\Filament\Resources\RoomTypes\Tables\RoomTypesTable;
use App\Models\room_types;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RoomTypesResource extends Resource
{
    protected static ?string $model = room_types::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::RectangleGroup;

    protected static ?string $recordTitleAttribute = 'room_types';

    protected static ?string $navigationLabel = 'Tipe Kamar';

    protected static string | UnitEnum | null $navigationGroup = 'Pengaturan Hotel';

    public static function form(Schema $schema): Schema
    {
        return RoomTypesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoomTypesTable::configure($table);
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
            'index' => ListRoomTypes::route('/'),
            'create' => CreateRoomTypes::route('/create'),
            'edit' => EditRoomTypes::route('/{record}/edit'),
        ];
    }
}
