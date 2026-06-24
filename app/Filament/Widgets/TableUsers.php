<?php

namespace App\Filament\Widgets;

use Filament\Actions\BulkActionGroup;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use App\Models\User;
use Str;

class TableUsers extends TableWidget
{
    protected static ?string $heading = 'User terakhir';
    protected static ?int $sort = 1;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => User::query()->latest())
            ->paginated([5])
            ->columns([
                TextColumn::make('id')
                    ->rowIndex()
                    ->sortable()
                    ->label('ID'),
                TextColumn::make('name')
                    ->weight(FontWeight::Medium)
                    ->label('User')
                    ->description(fn ($record) => Str::limit($record->email)),
                TextColumn::make('created_at')
                    ->icon(Heroicon::Calendar)
                    ->label('Dibuat')
                    ->date()
            ])
            ->paginated([5])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
