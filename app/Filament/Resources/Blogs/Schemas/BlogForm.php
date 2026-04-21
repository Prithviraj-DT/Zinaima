<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            TextInput::make('title')->required(),
            TextInput::make('image')->required(),
            TextInput::make('summary')->required(),
            Textarea::make('introduction')->required(),
            Textarea::make('detail')->required(),
            TagsInput::make('detailEx')->required(),
            TagsInput::make('benefits')->required(),
            TagsInput::make('challenges')->required(),
            Textarea::make('future')->required(),
            Textarea::make('conclusion')->required(),
            TextInput::make('publishedOn')->required()
        ]);
    }
}
