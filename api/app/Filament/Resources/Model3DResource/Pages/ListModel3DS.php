<?php

namespace App\Filament\Resources\Model3DResource\Pages;

use App\Filament\Resources\Model3DResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListModel3DS extends ListRecords
{
    protected static string $resource = Model3DResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
