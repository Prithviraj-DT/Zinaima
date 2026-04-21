<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
// use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

            // 🔹 Basic Info
            Section::make('Basic Info')
                ->schema([
                    TextInput::make('title')
                        ->required(),
                    Textarea::make('summary')
                        ->required(),
                    TextInput::make('icon')
                        ->required(),

                    TextInput::make('image'),

                    Textarea::make('introduction')
                        ->required(),
                ]),

            // 🔹 Offer (Object)
            Section::make('Offer')
                ->schema([
                    TextInput::make('offer.line')
                        ->label('Offer Line')
                        ->required(),

                    TagsInput::make('offer.details')
                        ->label('Offer Details')
                        ->placeholder('Press Enter to add'),
                ]),

            // 🔹 Process (Array of Objects)
            Section::make('Process')
                ->schema([
                    Repeater::make('process')
                        ->schema([
                            TextInput::make('title')
                                ->required(),

                            Textarea::make('details')
                                ->required(),
                        ])
                        ->addActionLabel('Add Step')
                        ->reorderable(),
                ]),

            // 🔹 Benefits (Simple Array)
            Section::make('Benefits')
                ->schema([
                    TagsInput::make('benefits')
                        ->placeholder('Press Enter to add'),
                ]),

            // 🔹 Future & Conclusion
            Section::make('Content')
                ->schema([
                    Textarea::make('future'),
                    Textarea::make('conclusion'),
                ]),
        ]);
    }
}
