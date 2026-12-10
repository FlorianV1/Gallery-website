<?php

namespace App\Filament\Pages\Tenancy;

use App\Models\Space;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class RegisterSpace extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Create a space';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(SpaceFields::make());
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRegistration(array $data): Model
    {
        $space = Space::create($data);
        $space->users()->attach(auth()->user());

        return $space;
    }
}
