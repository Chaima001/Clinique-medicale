<?php

namespace App\Filament\Resources\RendezvousResource\Pages;

use App\Filament\Resources\RendezvousResource;
use Filament\Resources\Pages\EditRecord;

class EditRendezvous extends EditRecord
{
    protected static string $resource = RendezvousResource::class;

    public function mount(int | string $record): void
    {
        if (!auth()->user()->can('modifier rendezvous')) {
            abort(403);
        }
        parent::mount($record);
    }
}