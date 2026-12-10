<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Space;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class SpaceFields
{
    /**
     * Name and link fields shared by creating and editing a space.
     *
     * @return array<int, TextInput>
     */
    public static function make(): array
    {
        return [
            TextInput::make('name')
                ->required()
                ->maxLength(100)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Get $get, Set $set, ?string $state) => blank($get('slug')) ? $set('slug', Str::slug($state)) : null),
            TextInput::make('slug')
                ->label('Link')
                ->prefix(url('/').'/')
                ->required()
                ->maxLength(60)
                ->regex('/^'.Space::slugPattern().'$/')
                ->validationMessages(['regex' => 'Use lowercase letters, numbers and dashes. Some words like "admin" are taken.'])
                ->unique(Space::class, 'slug', ignoreRecord: true),
        ];
    }
}
