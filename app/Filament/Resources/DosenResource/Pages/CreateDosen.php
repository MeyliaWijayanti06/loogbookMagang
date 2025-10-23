<?php

namespace App\Filament\Resources\DosenResource\Pages;

use App\Filament\Resources\DosenResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateDosen extends CreateRecord
{
    protected static string $resource = DosenResource::class;

    protected function afterCreate(): void
    {

        if ($this->record && $this->record->user) {
            $this->record->user->update(['role' => 'dosen']);
        }
    }
}
