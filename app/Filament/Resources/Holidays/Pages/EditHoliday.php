<?php

namespace App\Filament\Resources\Holidays\Pages;

use App\Filament\Resources\Holidays\HolidayResource;
use App\Mail\HolidayApproved;
use App\Mail\HolidayDeclined;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class EditHoliday extends EditRecord
{
    protected static string $resource = HolidayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $record->update($data);

        //MANDAR CORREO SOLO SI SE APRUEBA
        if($record->type == 'approved'){
            $user = User::find($record->user_id);
            $data = array(
             'name' => $user->name,
             'email' => $user->email,
             'day' => $record->day,
            );
        $recipient = $user;
   

     Notification::make()
          //  ->warning()
            ->body('El dia '.$data['day'].' a sido aprobado.')
            ->title('Solicitud de vacaciones')
            ->sendToDatabase($recipient);
            Mail::to($user)->send(new HolidayApproved($data));
        }
        else  if($record->type == 'decline'){
            $user = User::find($record->user_id);
            $data = array(
             'name' => $user->name,
             'email' => $user->email,
             'day' => $record->day,
            );

            $recipient = $user;
   

     Notification::make()
          //  ->warning()
            ->body('El dia '.$data['day'].' fue rechazada.')
            ->title('Solicitud de vacaciones')
            ->sendToDatabase($recipient);
            
            Mail::to($user)->send(new HolidayDeclined($data));
        }
        return ($record);
    }
}
