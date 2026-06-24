<?php

namespace App\Filament\Resources\RoomTypes\Pages;

use App\Filament\Resources\RoomTypes\RoomTypesResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRoomTypes extends CreateRecord
{
    protected ?string $heading = 'Buat tipe kamar';
    protected static string $resource = RoomTypesResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
