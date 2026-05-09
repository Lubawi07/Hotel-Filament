<?php

namespace App\Filament\Resources\RoomTypes\Pages;

use App\Filament\Resources\RoomTypes\RoomTypesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRoomTypes extends ListRecords
{
    protected static string $resource = RoomTypesResource::class;
    protected ?string $heading = 'Tipe Ruangan';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
