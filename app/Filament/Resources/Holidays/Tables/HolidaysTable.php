<?php

namespace App\Filament\Resources\Holidays\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class HolidaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
               TextColumn::make('calendar.name')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('user.name')
                    ->numeric()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('type')
    ->badge()
    ->color(fn (string $state): string => match ($state) {
        'pending' => 'warning',
        'approved' => 'success',
        'decline' => 'danger',
    })
                
                    ->searchable(),
                TextColumn::make('day')
                    ->dateTime()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
             SelectFilter::make('type')
                ->options([
                    'pending' => 'Pending',
                    'approved' => 'success',
                     'decline' => 'Declined',
                ]),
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
