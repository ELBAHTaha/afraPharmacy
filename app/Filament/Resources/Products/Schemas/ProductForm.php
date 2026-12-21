<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\ImageUploadField;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Tabs::make('Langues')
                            ->tabs([
                                Tab::make('Français')
                                    ->icon('heroicon-o-language')
                                    ->schema([
                                        TextInput::make('name_fr')
                                            ->label('Nom du produit (français)')
                                            ->required()
                                            ->maxLength(180),
                                        Textarea::make('description_fr')
                                            ->label('Description (français)')
                                            ->rows(5)
                                            ->maxLength(5000),
                                    ]),
                                Tab::make('العربية (arabe)')
                                    ->icon('heroicon-o-language')
                                    ->schema([
                                        TextInput::make('name_ar')
                                            ->label('اسم المنتج (arabe)')
                                            ->required()
                                            ->maxLength(180)
                                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                                        Textarea::make('description_ar')
                                            ->label('الوصف (arabe)')
                                            ->rows(5)
                                            ->maxLength(5000)
                                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                                    ]),
                            ]),
                        Section::make('Photo du produit')
                            ->schema([
                                ImageUploadField::make('image', 'products')
                                    ->label('Photo'),
                            ]),
                    ]),
                Grid::make(1)
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Prix et catégorie')
                            ->schema([
                                TextInput::make('price')
                                    ->label('Prix affiché')
                                    ->helperText('Laissez vide pour afficher « Prix sur demande ».')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(99999999.99)
                                    ->step(0.01)
                                    ->suffix('MAD'),
                                Select::make('category_id')
                                    ->label('Catégorie')
                                    ->relationship('category', 'name_fr', fn ($query) => $query->orderBy('sort_order'))
                                    ->required()
                                    ->native(false)
                                    ->preload(),
                            ]),
                        Section::make('Visibilité')
                            ->schema([
                                Toggle::make('is_published')
                                    ->label('Publié sur le site')
                                    ->helperText('Désactivez pour masquer le produit sans le supprimer (brouillon).')
                                    ->default(true),
                                Toggle::make('is_featured')
                                    ->label('Produit phare (page d’accueil)')
                                    ->default(false),
                            ]),
                        Section::make('Adresse de la page')
                            ->collapsed()
                            ->schema([
                                TextInput::make('slug')
                                    ->label('Identifiant dans l’URL')
                                    ->helperText('Laissez vide : il est créé automatiquement à partir du nom.')
                                    ->maxLength(180)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true),
                            ]),
                        Section::make('Produit de démonstration')
                            ->visible(fn (?Product $record): bool => (bool) $record?->is_demo)
                            ->schema([
                                Callout::make('Ceci est un exemple')
                                    ->description('Remplacez le nom, la photo et le prix par ceux d’un vrai produit puis décochez la case ci-dessous, ou supprimez ce produit.')
                                    ->warning(),
                                Toggle::make('is_demo')
                                    ->label('Marqué comme exemple (badge « Exemple » sur le site)'),
                            ]),
                    ]),
            ]);
    }
}
