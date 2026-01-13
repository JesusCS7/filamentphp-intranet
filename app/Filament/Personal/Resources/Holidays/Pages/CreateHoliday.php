<?php

namespace App\Filament\Personal\Resources\Holidays\Pages;

use App\Filament\Personal\Resources\Holidays\HolidayResource;
use App\Mail\HolidayPending;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CreateHoliday extends CreateRecord
{
    
    protected static string $resource = HolidayResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
{
    
    $data['user_id'] = Auth::user()->id;
    $data['type'] = 'pending';
    $userAdmin = User::find(2);
    $dataToSend = array(
        'day' => $data['day'],
        'name' => User::find($data['user_id'])->name,
        'email' => User::find($data['user_id'])->email,
    );
    
    Mail::to($userAdmin)->send(new HolidayPending($dataToSend));
    $recipient = auth()->user();
   

     Notification::make()
          //  ->warning()
            ->body('El dia '.$data['day'].' esta pendiente de aprobar.')
            ->title('Solicitud de vacaciones')
            ->sendToDatabase($recipient);
    return $data;
    }
}
