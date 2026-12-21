<?php

namespace App\Filament\Resources\HealthTips\Schemas;

use App\Models\HealthTip;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class HealthTipForm
{
    private const string BODY_HELP = 'Séparez les paragraphes par une ligne vide. Pour une liste à puces, commencez chaque ligne par « - ».';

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
                                TextInput::make('title_fr')
                                    ->label('Titre (français)')
                                    ->required()
                                    ->maxLength(160),
                                Textarea::make('summary_fr')
                                    ->label('Résumé (français)')
                                    ->helperText('Une ou deux phrases, affichées sur la carte du conseil.')
                                    ->required()
                                    ->rows(2)
                                    ->maxLength(300),
                                Textarea::make('body_fr')
                                    ->label('Texte du conseil (français)')
                                    ->helperText(self::BODY_HELP)
                                    ->required()
                                    ->rows(14)
                                    ->maxLength(8000),
                            ]),
                        Tab::make('العربية (arabe)')
                            ->schema([
                                TextInput::make('title_ar')
                                    ->label('العنوان (arabe)')
                                    ->required()
                                    ->maxLength(160)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                                Textarea::make('summary_ar')
                                    ->label('الملخص (arabe)')
                                    ->required()
                                    ->rows(2)
                                    ->maxLength(300)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                                Textarea::make('body_ar')
                                    ->label('نص النصيحة (arabe)')
                                    ->helperText(self::BODY_HELP)
                                    ->required()
                                    ->rows(14)
                                    ->maxLength(8000)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                            ]),
                    ]),
                Section::make('Affichage')
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Visible sur le site')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Mettre en avant sur l’accueil')
                            ->helperText('L’accueil affiche 3 conseils : ceux mis en avant d’abord.'),
                        Select::make('icon')
                            ->label('Icône')
                            ->options(HealthTip::ICONS)
                            ->default('heart-pulse')
                            ->required()
                            ->native(false),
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
