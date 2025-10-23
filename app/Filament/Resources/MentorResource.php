<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MentorResource\Pages;
use App\Filament\Resources\MentorResource\RelationManagers;
use App\Models\Mentor;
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

class MentorResource extends Resource
{
    protected static ?string $model = Mentor::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?string $navigationGroup = 'Data Master';
    protected static ?string $navigationLabel = 'Pembimbing Lapangan';
    protected static ?string $pluralModelLabel = 'Pembimbing Lapangan';
    protected static ?string $modelLabel = 'Pembimbing Lapangan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->label('User')
                    ->options(\App\Models\User::query()->where(function ($query) {
                        $query->where('role', '=', 'mentor')
                            ->orWhereNull('role');
                    })->pluck('name', 'id'))
                    ->searchable()->required(),
                Select::make('mitra_id')
                    ->label('Mitra')
                    ->options(\App\Models\Mitra::all()->pluck('nama_mitra', 'id'))
                    ->searchable()->required(),
                TextInput::make('nama')->label('Nama')->required(),
                TextInput::make('no_hp')->label('No. HP')->required(),
                TextInput::make('jabatan')->label('Jabatan')->required(),
                TextInput::make('bidang_keahlian')->label('Bidang Keahlian')->required(),
                TextInput::make('alamat')->label('Alamat')->required(),
                TextInput::make('email')->label('Email')->email()->required(),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('user.name')->label('User')->sortable()->searchable(),
                TextColumn::make('mitra.nama_mitra')->label('Mitra')->sortable()->searchable(),
                TextColumn::make('nama')->label('Nama')->sortable()->searchable(),
                TextColumn::make('no_hp')->label('No. HP')->sortable()->searchable(),
                TextColumn::make('jabatan')->label('Jabatan')->sortable()->searchable(),
                TextColumn::make('bidang_keahlian')->label('Bidang Keahlian')->sortable()->searchable(),
                TextColumn::make('alamat')->label('Alamat')->sortable()->searchable(),
                TextColumn::make('email')->label('Email')->sortable()->searchable(),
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
            'index' => Pages\ListMentors::route('/'),
            'create' => Pages\CreateMentor::route('/create'),
            'edit' => Pages\EditMentor::route('/{record}/edit'),
        ];
    }
}
