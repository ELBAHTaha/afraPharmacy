<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Tabs::make('Langues')
                    ->columnSpan(['lg' => 2])
                    ->tabs([
                        Tab::make('Français')
                            ->schema([
                                TextInput::make('question_fr')
                                    ->label('Question (français)')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('answer_fr')
                                    ->label('Réponse (français)')
                                    ->required()
                                    ->rows(5)
                                    ->maxLength(2000),
                            ]),
                        Tab::make('العربية (arabe)')
                            ->schema([
                                TextInput::make('question_ar')
                                    ->label('السؤال (arabe)')
                                    ->required()
                                    ->maxLength(255)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                                Textarea::make('answer_ar')
                                    ->label('الجواب (arabe)')
                                    ->required()
                                    ->rows(5)
                                    ->maxLength(2000)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                            ]),
                    ]),
                Section::make('Affichage')
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Visible sur le site')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Ordre d’affichage')
                            ->helperText('Les plus petits nombres apparaissent en premier.')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->maxValue(1000)
                            ->default(100),
                    ]),
            ]);
    }
}
