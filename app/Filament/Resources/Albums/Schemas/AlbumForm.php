<?php

namespace App\Filament\Resources\Albums\Schemas;

use App\Models\Album;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Album')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        DatePicker::make('taken_on')
                            ->label('Date')
                            ->required()
                            ->default(today())
                            ->native(false)
                            ->displayFormat('j M Y'),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_public')
                            ->label('Public')
                            ->helperText('Anyone who knows the space link can open it, no code needed.')
                            ->live()
                            ->afterStateUpdated(fn (Set $set, bool $state) => $state ? $set('access_code', null) : null),
                        TextInput::make('access_code')
                            ->label('Access code')
                            ->helperText('Visitors type this to open the album.')
                            ->maxLength(50)
                            ->requiredUnless('is_public', true)
                            ->hidden(fn (Get $get): bool => (bool) $get('is_public'))
                            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? Str::lower(trim($state)) : null)
                            ->suffixAction(
                                Action::make('generateCode')
                                    ->icon('heroicon-o-arrow-path')
                                    ->tooltip('Generate a code')
                                    ->action(fn (Set $set) => $set('access_code', Str::lower(Str::random(4)).random_int(10, 99))),
                            ),
                    ]),

                Section::make('Sharing')
                    ->visibleOn('edit')
                    ->schema([
                        TextEntry::make('album_link')
                            ->label('Album page')
                            ->state(fn (Album $record): string => route('albums.show', [$record->space, $record]))
                            ->url(fn (Album $record): string => route('albums.show', [$record->space, $record]), shouldOpenInNewTab: true)
                            ->copyable(),
                        TextEntry::make('share_link')
                            ->label('Share link')
                            ->helperText('Opens the album straight away, no code needed. Regenerate it to cut off everyone who has the old one.')
                            ->state(fn (Album $record): string => route('albums.join', $record->share_token))
                            ->copyable()
                            ->hintAction(
                                Action::make('regenerateShareLink')
                                    ->label('Regenerate')
                                    ->requiresConfirmation()
                                    ->action(function (Album $record): void {
                                        $record->regenerateShareToken();
                                        Notification::make()->title('New share link created')->success()->send();
                                    }),
                            ),
                    ])
                    ->columnSpanFull(),
            ])
            ->columns(1);
    }
}
