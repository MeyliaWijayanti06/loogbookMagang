<?php

namespace App\Filament\Resources\MitraResource\Pages;

use App\Filament\Resources\MitraResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMitra extends CreateRecord
{
    protected static string $resource = MitraResource::class;

    protected function afterCreate(): void
    {

        if ($this->record && $this->record->user) {
            $this->record->user->update(['role' => 'mitra']);
        }
    }
}
