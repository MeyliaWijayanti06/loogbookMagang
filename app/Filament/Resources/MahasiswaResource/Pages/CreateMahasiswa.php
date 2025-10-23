<?php

namespace App\Filament\Resources\MahasiswaResource\Pages;

use App\Filament\Resources\MahasiswaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMahasiswa extends CreateRecord
{
    protected static string $resource = MahasiswaResource::class;

    protected function afterCreate(): void
    {

        if ($this->record && $this->record->user) {
            $this->record->user->update(['role' => 'mahasiswa']);
        }
    }
}
