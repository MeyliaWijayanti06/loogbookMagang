<?php

namespace App\Filament\User\Pages;

use Filament\Actions\Action;
use Filament\Actions\Concerns\CanNotify;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SettingUsers extends Page implements HasForms
{

    use CanNotify;
    use InteractsWithForms;

    protected static ?string $title = 'Pengaturan User';

    protected static ?string $slug = 'pengaturan-user';

    protected static ?string $navigationLabel = 'Pengaturan User';

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Setting';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.user.pages.setting-users';

    // inisialisasi properti untuk menampung nilai form

    public ?array $data = [];


    public function mount(): void
    {

        $this->form->fill([
            "name" => auth()->user()->name,
            "username" => auth()->user()->username,
            "email" => auth()->user()->email,
        ]);
    }

    public function form(Form $form): Form
    {

        return $form
            ->columns(2)
            ->schema([
                TextInput::make('name')
                    ->default(auth()->user()->name)
                    ->label('Nama')
                    ->required(),
                TextInput::make('username')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required(),
            ])->statePath('data');
    }

    protected function getFormActions(): array
    {
        // dd('test');
        return [
            Action::make('save')
                ->label(__('filament-panels::resources/pages/edit-record.form.actions.save.label'))
                ->submit('save'),
        ];
    }

    public function save()
    {
        $data = $this->form->getState();


        // update data user yang sedang login
        auth()->user()->update($data);

        Notification::make()
            ->title('Berhasil')
            ->body('Data user berhasil disimpan.')
            ->success()
            ->send();
    }
}
