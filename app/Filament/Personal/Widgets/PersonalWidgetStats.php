<?php

namespace App\Filament\Personal\Widgets;

use App\Models\Holiday;
use App\Models\Timesheet;
use App\Models\user;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class PersonalWidgetStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
  
        
        return [
          Stat::make('Pending Holidays', $this->getPendingHoliday(Auth::user())),
            Stat::make('Approved Holidays', $this->getApprovedHoliday(Auth::user())),
            Stat::make('Total Work', $this->getTotalWork(Auth::user())),
            Stat::make('Total Paused', $this->getTotalPause(Auth::user())),
        
        ];
    }
    protected function getPendingHoliday(user $user){
    $totalPendingHolidays = Holiday::where('user_id',$user->id)
    ->where('type','pending')->get()->count();
    return $totalPendingHolidays;
    }
    protected function getApprovedHoliday(user $user){
    $totalApprovedHolidays = Holiday::where('user_id',$user->id)
    ->where('type','approved')->get()->count();
    return $totalApprovedHolidays;
    }
    protected function getTotalWork(user $user){
        $timesheets = Timesheet::where('user_id', $user->id)
        ->where('type','work')->whereDate('created_at', Carbon::today())->get();

        $sumHours = 0;
        foreach ($timesheets as $timesheet){
            $starTime = Carbon::parse($timesheet -> day_in);
            $finishTime = Carbon::parse($timesheet -> day_out);

            $totalDuration = $starTime->diffInSeconds($finishTime);
            $sumHours = $sumHours + $totalDuration;
            $interval = \Carbon\CarbonInterval::seconds($sumHours)->cascade();
        }
      
    return $interval;
    }

    protected function getTotalPause(user $user){
        $timesheets = Timesheet::where('user_id', $user->id)
        ->where('type','pause')->whereDate('created_at', Carbon::today())->get();

        $sumHours = 0;
        foreach ($timesheets as $timesheet){
            $starTime = Carbon::parse($timesheet -> day_in);
            $finishTime = Carbon::parse($timesheet -> day_out);

            $totalDuration = $starTime->diffInSeconds($finishTime);
            $sumHours = $sumHours + $totalDuration;
            $interval = \Carbon\CarbonInterval::seconds($sumHours)->cascade();
        }
      
    return $interval;
    }
}
