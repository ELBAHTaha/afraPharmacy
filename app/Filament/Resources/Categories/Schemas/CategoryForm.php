<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Support\ImageUploadField;
use App\Models\Category;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class CategoryForm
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
                                TextInput::make('name_fr')
                                    ->label('Nom (français)')
                                    ->required()
                                    ->maxLength(150),
                                Textarea::make('description_fr')
                                    ->label('Description (français)')
                                    ->rows(3)
                                    ->maxLength(1000),
                            ]),
                        Tab::make('العربية (arabe)')
                            ->schema([
                                TextInput::make('name_ar')
                                    ->label('الاسم (arabe)')
                                    ->required()
                                    ->maxLength(150)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                                Textarea::make('description_ar')
                                    ->label('الوصف (arabe)')
                                    ->rows(3)
                                    ->maxLength(1000)
                                    ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                            ]),
                    ]),
                Grid::make(1)
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Affichage')
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Visible sur le site')
                                    ->helperText('Une catégorie masquée cache aussi ses produits.')
                                    ->default(true),
                                Select::make('icon')
                                    ->label('Icône')
                                    ->options(Category::ICONS)
                                    ->default('leaf')
                                    ->required()
                                    ->native(false),
                                TextInput::make('sort_order')
                                    ->label('Ordre d’affichage')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->maxValue(1000)
                                    ->default(10),
                            ]),
                        Section::make('Image (facultatif)')
                            ->description('Remplace l’icône dans le menu des catégories.')
                            ->schema([
                                ImageUploadField::make('image', 'categories')
                                    ->label('Image'),
                            ]),
                    ]),
            ]);
    }
}
