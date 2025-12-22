<?php

namespace App\Filament\Resources\CustomDomainRequestResource\Pages;

use App\Filament\Resources\CustomDomainRequestResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomDomainActivated;

class EditCustomDomainRequest extends EditRecord
{
    protected static string $resource = CustomDomainRequestResource::class;

    protected function afterSave(): void
    {
        $record = $this->record;
        
        // Send email when status changes to active
        if ($record->status === 'active' && $record->wasChanged('status')) {
            $record->update(['activated_at' => now()]);
            Mail::to($record->user->email)->send(new CustomDomainActivated($record));
        }
    }
}
