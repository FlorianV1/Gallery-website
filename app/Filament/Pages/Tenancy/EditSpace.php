<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditSpace extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Space settings';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Space')->schema(SpaceFields::make()),
            Section::make('Members')
                ->description('Members can upload and manage every album in this space. They need an account first: send them to the sign-up page.')
                ->schema([
                    Select::make('users')
                        ->hiddenLabel()
                        ->relationship('users', 'email')
                        ->multiple()
                        ->searchable()
                        ->searchPrompt('Type their full email address')
                        // Exact match only, so members can't browse every account's email.
                        ->getSearchResultsUsing(fn (string $search): array => User::where('email', trim($search))->pluck('email', 'id')->all()),
                ]),
        ]);
    }

    protected function afterSave(): void
    {
        // Never let someone remove themselves and lose the space mid-edit.
        $this->tenant->users()->syncWithoutDetaching([auth()->id()]);
    }
}
