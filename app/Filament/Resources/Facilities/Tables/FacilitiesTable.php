<?php

namespace App\Filament\Resources\Facilities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class FacilitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->label('ID'),
                TextColumn::make('name')
                    ->label('Name'),
                IconColumn::make('icon')
                    ->icon(fn(string $state): Heroicon => match ($state) {
                        'wifi' => Heroicon::Wifi,
                        'snowflake' => Heroicon::Cloud,
                        'tv' => Heroicon::Tv,
                        'coffee' => Heroicon::Cake,
                        'pool' => Heroicon::Lifebuoy,
                        'dumbbell' => Heroicon::Heart,
                        'car' => Heroicon::Truck,
                        'shirt' => Heroicon::Tag,
                        'utensils' => Heroicon::Cake,
                        'bell' => Heroicon::Bell,
                    })
                    ->label('Icon'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Dibuat'),
                ToggleColumn::make('is_active')
                    ->onColor('success')
                    ->offColor('danger')

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
