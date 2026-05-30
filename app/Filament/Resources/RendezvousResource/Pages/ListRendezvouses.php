<?php

namespace App\Filament\Resources\RendezvousResource\Pages;

use App\Filament\Resources\RendezvousResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRendezvouses extends ListRecords
{
    protected static string $resource = RendezvousResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
