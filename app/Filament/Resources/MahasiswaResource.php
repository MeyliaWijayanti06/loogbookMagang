<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MahasiswaResource\Pages;
use App\Filament\Resources\MahasiswaResource\RelationManagers;
use App\Models\Mahasiswa;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MahasiswaResource extends Resource
{
    protected static ?string $model = Mahasiswa::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Mahasiswa';
    protected static ?string $pluralModelLabel = 'Mahasiswa';
    protected static ?string $modelLabel = 'Mahasiswa';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->label('User')
                    ->options(\App\Models\User::query()->where(function ($query) {
                        $query->where('role', '=', '')
                            ->orWhereNull('role');
                    })->pluck('name', 'id'))
                    ->searchable()->required(),
                TextInput::make('nama')->label('Nama')->required(),
                TextInput::make('no_hp')->label('No. HP')->required(),
                TextInput::make('jurusan')->label('Jurusan')->required(),
                TextInput::make('fakultas')->label('Fakultas')->required(),
                Select::make('dosen_id')
                    ->label('Dosen')
                    ->options(\App\Models\Dosen::all()->pluck('nama', 'id'))
                    ->searchable(),
                Select::make('mitra_id')
                    ->label('mitra')
                    ->options(\App\Models\Mitra::all()->pluck('nama_mitra', 'id'))
                    ->searchable(),
                Select::make('mentor_id')
                    ->label('Pembimbing Lapangan')
                    ->options(\App\Models\Mentor::all()->pluck('nama', 'id'))
                    ->searchable(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('user.name')->label('User')->sortable()->searchable(),
                TextColumn::make('nama')->label('Nama')->sortable()->searchable(),
                TextColumn::make('no_hp')->label('No. HP')->sortable()->searchable(),
                TextColumn::make('jurusan')->label('Jurusan')->sortable()->searchable(),
                TextColumn::make('fakultas')->label('Fakultas')->sortable()->searchable(),
                TextColumn::make('dosen.nama')->label('Dosen Pembimbing')->sortable()->searchable(),
                TextColumn::make('mitra.nama_mitra')->label('Mitra')->sortable()->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMahasiswas::route('/'),
            'create' => Pages\CreateMahasiswa::route('/create'),
            'edit' => Pages\EditMahasiswa::route('/{record}/edit'),
        ];
    }
}
