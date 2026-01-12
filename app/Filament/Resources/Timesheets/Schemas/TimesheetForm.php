<?php

namespace App\Filament\Resources\Timesheets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Date;

class TimesheetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('calendar_id')
                    ->relationship(name: 'calendar',titleAttribute: 'name')
                    ->required(),
                 Select::make('user_id')
                    ->relationship(name: 'user',titleAttribute: 'name')
                    ->required(),
                Select::make('type')
                    ->options([
                        'work' => 'Working',
                        'pause' => 'In Pause',
                       
                    ])    
                ->required()
                    ->default('work'),
                DatePicker::make('day_in')
                    ->required(),
                DatePicker::make('day_out')
                    ->required(),
            ]);
    }
}
