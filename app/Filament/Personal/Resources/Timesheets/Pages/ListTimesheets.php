<?php

namespace App\Filament\Personal\Resources\Timesheets\Pages;

use App\Filament\Personal\Resources\Timesheets\TimesheetResource;
use App\Models\Timesheet;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListTimesheets extends ListRecords
{
    protected static string $resource = TimesheetResource::class;

    protected function getHeaderActions(): array
    {
        $lastTimesheet = Timesheet::where('user_id',Auth::user()->id)->orderBy('id','desc')->first();
        if($lastTimesheet == null ){
            return [
        Action::make('inWork')
            ->label('Entrar a Trabajar')
            ->color('success')
            ->requiresConfirmation()
             ->keyBindings(['command+1', 'ctrl+1'])
            ->action(function (){
                $user = Auth::user();
                $timesheet = new Timesheet();
                $timesheet->calendar_id = 1;
                $timesheet->user_id = $user -> id;
                $timesheet->day_in = Carbon::now();
                $timesheet->type = 'work';
                $timesheet->save();
                }),
            ];
        }
        return [
            
            Action::make('inWork')
            ->label('Entrar a Trabajar')
            ->color('success')
            ->requiresConfirmation()
            ->keyBindings(['command+1', 'ctrl+1'])
            ->visible(!$lastTimesheet->day_out == null)
            ->disabled($lastTimesheet->day_out == null)
            ->action(function (){
                $user = Auth::user();
                $timesheet = new Timesheet();
                $timesheet->calendar_id = 1;
                $timesheet->user_id = $user -> id;
                $timesheet->day_in = Carbon::now();
                $timesheet->type = 'work';
                $timesheet->save();
                Notification::make()
                ->title('Has entrado a trabajar')
                ->send();

            }),
            Action::make('StopWork')
            ->label('Parar de Trabajar')
            ->color('success')
            ->requiresConfirmation()
            ->keyBindings(['command+2', 'ctrl+2'])
            ->visible($lastTimesheet->day_out == null)
            ->visible($lastTimesheet->day_out == null && $lastTimesheet->type!='pause')
            ->disabled(!$lastTimesheet->day_out == null)
            ->action(function () use($lastTimesheet) {
            $lastTimesheet->day_out = Carbon::now();
            $lastTimesheet->save();

            }),
            Action::make('inPause')
            ->label('Pausar el Trabajo')
            ->color('info')
            ->requiresConfirmation()
            ->visible($lastTimesheet->day_out == null)
            ->visible($lastTimesheet->day_out == null && $lastTimesheet->type!='pause')
            ->disabled(!$lastTimesheet->day_out == null)            
            ->action(function() use($lastTimesheet){
            $lastTimesheet->day_out = Carbon::now();
            $lastTimesheet->save();
            $timesheet = new Timesheet();
            $timesheet->calendar_id = 1;
            $timesheet->user_id = Auth::user()->id;
            $timesheet->day_in = Carbon::now();
            $timesheet->type = 'pause';
            $timesheet->save();
            }),
            Action::make('StopPause')
            ->label('Terminar Pausa')
            ->color('info')
            ->requiresConfirmation()
            ->visible($lastTimesheet->day_out == null && $lastTimesheet->type=='pause')
            ->disabled(!$lastTimesheet->day_out == null)            
            ->action(function() use($lastTimesheet){
            $lastTimesheet->day_out = Carbon::now();
            $lastTimesheet->save();
            $timesheet = new Timesheet();
            $timesheet->calendar_id = 1;
            $timesheet->user_id = Auth::user()->id;
            $timesheet->day_in = Carbon::now();
            $timesheet->type = 'work';
            $timesheet->save();
            }),
        ];
    }
}
