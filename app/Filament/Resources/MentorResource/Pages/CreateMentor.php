<?php

namespace App\Filament\Resources\MentorResource\Pages;

use App\Filament\Resources\MentorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMentor extends CreateRecord
{
    protected static string $resource = MentorResource::class;

    protected function afterCreate(): void
    {

        if ($this->record && $this->record->user) {
            $this->record->user->update(['role' => 'mentor']);
        }
    }
}
