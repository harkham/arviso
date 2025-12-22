<?php

namespace App\Filament\Resources\CustomDomainRequestResource\Pages;

use App\Filament\Resources\CustomDomainRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListCustomDomainRequests extends ListRecords
{
    protected static string $resource = CustomDomainRequestResource::class;
}
