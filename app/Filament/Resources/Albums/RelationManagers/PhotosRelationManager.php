<?php

namespace App\Filament\Resources\Albums\RelationManagers;

use App\Models\Album;
use App\Models\Photo;
use App\Services\PhotoUploader;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    protected static ?string $title = 'Photos & videos';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('original_name')
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->paginated([24, 48, 96])
            ->columns([
                ImageColumn::make('preview')
                    ->state(fn (Photo $record): ?string => $record->isVideo() ? null : $record->url('thumb'))
                    ->imageSize(64),
                TextColumn::make('original_name')
                    ->label('File')
                    ->searchable()
                    ->description(fn (Photo $record): ?string => $record->isVideo() ? 'Video' : null),
                IconColumn::make('is_cover')
                    ->label('Cover')
                    ->state(fn (Photo $record): bool => $record->id === $this->getOwnerRecord()->cover_photo_id)
                    ->boolean()
                    ->falseIcon(null),
            ])
            ->headerActions([
                Action::make('upload')
                    ->label('Upload')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->schema([
                        FileUpload::make('files')
                            ->hiddenLabel()
                            ->multiple()
                            ->disk('local')
                            ->directory('uploads')
                            ->visibility('private')
                            ->acceptedFileTypes(['image/*', 'video/mp4', 'video/quicktime', 'video/webm'])
                            ->maxSize(512000)
                            ->maxParallelUploads(3)
                            ->storeFileNamesIn('names')
                            ->panelLayout('grid')
                            ->required(),
                    ])
                    ->action(function (array $data, PhotoUploader $uploader): void {
                        /** @var Album $album */
                        $album = $this->getOwnerRecord();
                        $uploader->attach($album, $data['names']);

                        Notification::make()->title(count($data['names']).' uploaded')->success()->send();
                    }),
            ])
            ->recordActions([
                Action::make('makeCover')
                    ->label('Set as cover')
                    ->icon('heroicon-o-star')
                    ->hidden(fn (Photo $record): bool => $record->isVideo())
                    ->action(fn (Photo $record) => $this->getOwnerRecord()->update(['cover_photo_id' => $record->id])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
