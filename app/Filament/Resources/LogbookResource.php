<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LogbookResource\Pages;
use App\Filament\Resources\LogbookResource\RelationManagers;
use App\Models\Logbook;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LogbookResource extends Resource
{
    protected static ?string $model = Logbook::class;

    protected static ?string $title = 'Logbook Mahasiswa';

    protected static ?string $slug = 'logbook-mahasiswa';

    protected static ?string $navigationLabel = 'Logbook Mahasiswa';

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationGroup = 'Akademik';


    public static function form(Form $form): Form
    {

        return $form
            ->schema([
                TextInput::make('deskripsi')->required(),
                TimePicker::make('waktu_mulai')->withoutSeconds()->required(),
                TimePicker::make('waktu_selesai')->withoutSeconds()->required(),
                FileUpload::make('foto')
                    ->image()
                    ->directory('uploads/posts')
                    ->preserveFilenames()
                    ->imagePreviewHeight('250')
                    ->maxSize(2048)
                    ->hiddenOn('create')->deletable(),
                Hidden::make('user_id')->default(auth()->id()),
                Hidden::make('status')->default('Belum Mulai'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('uuid')->sortable(),
                TextColumn::make('deskripsi')->sortable()->searchable(),
                TextColumn::make('status')->badge()->color(fn(string $state): string => match ($state) {
                    'Dalam Pengerjaan' => 'info',
                    'Selesai' => 'success',
                    'Belum Mulai' => 'danger',
                })->sortable()->searchable(),
                TextColumn::make('waktu_mulai')->dateTime('H:i')->sortable(),
                TextColumn::make('waktu_selesai')->dateTime('H:i')->sortable(),
                TextColumn::make('created_at')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('updated_at')->dateTime('d M Y H:i')->sortable(),
                ImageColumn::make('foto')->label('Foto Bukti')
                    ->disk('public')
                    ->height(60)->defaultImageUrl(url('storage/image placeholder.jpg'))
                    ->extraImgAttributes([
                        'style' => 'border-radius: 5px;',
                    ]),

                ViewColumn::make('approval')
                    ->label('Status TTD')->getStateUsing(fn($record) => $record->approval ? '<img src="https://upload.wikimedia.org/wikipedia/commons/0/04/Tanda_tangan_bapak.png" style="height: 60px; border-radius: 5px;" class="max-w-none object-cover object-center ring-white dark:ring-gray-900">' : "❌ Belum Disetujui")->view('filament.user.custom.ttd-column'),

            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'belum selesai' => 'Belum Selesai',
                    'sedang berlangsung' => 'Sedang Berlangsung',
                    'selesai' => 'Selesai',
                ])->label('Status'),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
                Action::make('print_pdf')
                    ->label('Print PDF')
                    ->icon('heroicon-o-printer')
                    ->url(fn($record) => route('logbook.print', $record))
                    ->openUrlInNewTab(),
            ])
            ->headerActions([
                Action::make('print_all_pdf')
                    ->label('Download PDF List')
                    ->icon('heroicon-o-printer')
                    ->url(route('logbook.printAll'))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => Pages\ListLogbooks::route('/'),
            // 'create' => Pages\CreateLogbook::route('/create'),
            'edit' => Pages\EditLogbook::route('/{record}/edit'),
        ];
    }
}
