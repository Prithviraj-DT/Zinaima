<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;


class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
            TextInput::make('name'),
            TextInput::make('email'),
            TextInput::make('phone'),
            TextInput::make('company'),
            TextInput::make('service'),
            Textarea::make('comments'),
            TextInput::make('mode'),
            TextInput::make('slotdate'),
            TextInput::make('slottime'),
        ]);
    }
}
