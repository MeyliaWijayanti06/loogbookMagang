<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MitraResource\Pages;
use App\Filament\Resources\MitraResource\RelationManagers;
use App\Models\Mitra;
use App\Models\User;
use Dom\Text;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class MitraResource extends Resource
{
    protected static ?string $model = Mitra::class;

    protected static ?string $navigationGroup = 'Data Master';

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Mitra';
    protected static ?string $pluralModelLabel = 'Mitra';
    protected static ?string $modelLabel = 'Mitra';

    public static function form(Form $form): Form
    {

        return $form
            ->schema([
                Select::make('user_id')
                    ->label('User')
                    ->options(User::query()->where(function ($query) {
                        $query->where('role', '=', '')
                            ->orWhereNull('role');
                    })->pluck('name', 'id'))
                    ->searchable()->required(),
                TextInput::make('nama_mitra')->label('Nama Mitra')->required(),
                TextInput::make('alamat')->label('Alamat'),
                TextInput::make('no_hp')->label('No. HP')->numeric()->required(),
                TextInput::make('email')->label('Email')->email()->required(),
                TextInput::make('bidang_usaha')->label('Bidang Usaha')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('user.name')->label('User')->sortable()->searchable(),
                TextColumn::make('nama_mitra')->label('Nama Mitra')->sortable()->searchable(),
                TextColumn::make('alamat')->label('Alamat')->sortable()->searchable(),
                TextColumn::make('no_hp')->label('No. HP')->sortable()->searchable(),
                TextColumn::make('email')->label('Email')->sortable()->searchable(),
                TextColumn::make('bidang_usaha')->label('Bidang Usaha')->sortable()->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListMitras::route('/'),
            'create' => Pages\CreateMitra::route('/create'),
            'edit' => Pages\EditMitra::route('/{record}/edit'),
        ];
    }
}
