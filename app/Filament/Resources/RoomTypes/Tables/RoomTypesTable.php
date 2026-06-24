<?php

namespace App\Filament\Resources\RoomTypes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RoomTypesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->label('ID'),
                TextColumn::make('type')
                    ->weight(FontWeight::SemiBold)
                    ->label('Tipe'),
                TextColumn::make('description')
                    ->wrap()
                    ->lineClamp(2)
                    ->weight(FontWeight::Medium)
                    ->label('Deskripsi'),
                TextColumn::make('capacity')
                    ->icon(Heroicon::User)
                    ->label('Kapasitas'),
                TextColumn::make('created_at')
                    ->since()
                    ->label('Dibuat'),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->label('Diupdate')
            ])
            ->paginated(false)
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
