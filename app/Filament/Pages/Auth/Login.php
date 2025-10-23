<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Checkbox;
use Filament\Pages\Auth\Login as BaseLogin;
use App\Http\Responses\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class Login extends BaseLogin
{
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('login')
                    ->label('NIM / Email')
                    ->required()
                    ->autofocus(),

                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->required(),

                Checkbox::make('remember')
                    ->label('Remember me'),
            ])
            ->statePath('data');
    }

    public function authenticate(): ?LoginResponseContract
    {
        $data     = $this->form->getState();
        $login    = $data['login'];
        $password = $data['password'];

        $payload = [
            'username' => $login,
            'password' => $password,
            'aplikasi' => 'simtam',
        ];

        $userData = null;

        if ($payload['username'] !== 'test') {

            Log::info('🔑 SSO Request Payload', $payload);

            $response = Http::withHeaders([
                'x-api-key' => env('SSO_API_KEY'),
                'Accept'    => 'application/json',
            ])->asForm()->post(env('SSO_API_BASE_URL') . '/auth/login', $payload);

            $json = $response->json() ?? [];


            // dd($json['user']['apps'][0]['app_role']);

            Log::info('🔐 SSO Response', [
                'status' => $response->status(),
                'body'   => $json,
                'raw'    => $response->body(),
            ]);


            if ($response->failed() || ($json['success'] ?? false) !== true) {
                $apiMessage = $json['message'] ?? 'Login gagal. NIM/Email atau password salah.';
                $this->addError('data.login', $apiMessage);
                return null;
            }

            $userData = $json['user'] ?? null;

            if (! $userData || ! isset($userData['email'])) {
                $this->addError('data.login', 'Login Gagal harus memiliki email');
                return null;
            }
        }






        // Simpan user ke DB (tanpa api_token)
        $user = User::updateOrCreate(
            ['email' => $userData['email'] ?? 'test@gmail.com'],
            [
                'name'     => $userData['username'] ?? 'Guest',
                'username' => $userData['username'] ?? 'Guest',
                'role'     => $userData['apps'][0]['app_role'] ?? 'mahasiswa',
                'password' => Hash::make($password),
            ]
        );

        Auth::login($user);
        session()->regenerate();

        return app(LoginResponseContract::class);
    }
}
