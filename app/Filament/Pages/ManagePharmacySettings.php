<?php

namespace App\Filament\Pages;

use App\Filament\Support\ImageUploadField;
use App\Models\PharmacySetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

/**
 * Public information shown on the website: contact details, opening hours, garde, map, logo, social links.
 *
 * @property-read Schema $form
 */
class ManagePharmacySettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static ?string $navigationLabel = 'Paramètres de la pharmacie';

    protected static ?string $title = 'Paramètres de la pharmacie';

    protected static ?string $slug = 'parametres';

    protected static ?int $navigationSort = 5;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Gate::allows('update', PharmacySetting::current());
    }

    public function mount(): void
    {
        $this->form->fill($this->getRecord()->attributesToArray());
    }

    protected function getRecord(): PharmacySetting
    {
        return PharmacySetting::row();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->model($this->getRecord())
            ->statePath('data')
            ->components([
                Section::make('Identité')
                    ->columns(2)
                    ->schema([
                        TextInput::make('pharmacy_name')
                            ->label('Nom de la pharmacie')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('pharmacist_name_fr')
                            ->label('Pharmacien(ne) titulaire')
                            ->placeholder('Nasrin Arigui')
                            ->helperText('Affiché dans la section « À propos », précédé de « Dr ». Laissez vide pour ne rien afficher.')
                            ->maxLength(120),
                        TextInput::make('pharmacist_name_ar')
                            ->label('Pharmacien(ne) titulaire (arabe)')
                            ->helperText('Orthographe arabe du nom. Si vide, le nom en français est utilisé.')
                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar'])
                            ->maxLength(120),
                        ImageUploadField::make('logo', 'branding')
                            ->label('Logo (facultatif)')
                            ->helperText('Laissez vide pour utiliser le logo par défaut. PNG ou WebP sur fond transparent de préférence.'),
                    ]),

                Section::make('Contact')
                    ->description('Le numéro WhatsApp reçoit toutes les demandes de produits et les photos d’ordonnance.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('whatsapp_number')
                            ->label('Numéro WhatsApp')
                            ->placeholder('06 12 34 56 78 ou +212 6 12 34 56 78')
                            ->helperText('Format marocain ou international.')
                            ->tel()
                            ->regex('/^\+?[0-9 ().-]{9,20}$/')
                            ->maxLength(20),
                        TextInput::make('phone')
                            ->label('Téléphone')
                            ->tel()
                            ->regex('/^\+?[0-9 ().-]{9,20}$/')
                            ->maxLength(30),
                        TextInput::make('email')
                            ->label('E-mail (facultatif)')
                            ->email()
                            ->maxLength(150),
                    ]),

                Section::make('Adresse et carte')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address_fr')
                            ->label('Adresse (français)')
                            ->placeholder('Rue, quartier, Nador')
                            ->maxLength(255),
                        TextInput::make('address_ar')
                            ->label('العنوان (arabe)')
                            ->maxLength(255)
                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                        TextInput::make('google_maps_url')
                            ->label('Lien Google Maps (facultatif)')
                            ->helperText('Pour placer le repère exactement, collez le lien complet de la barre d’adresse de Google Maps (il contient les coordonnées). Un lien court « maps.app.goo.gl » ou l’absence de lien : la carte est calculée à partir de l’adresse.')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull(),
                    ]),

                Section::make('Horaires et garde')
                    ->description('Écrivez une ligne par jour ou par période, par exemple « Lundi – Samedi : 9h00 – 20h00 ».')
                    ->columns(2)
                    ->schema([
                        Textarea::make('opening_hours_fr')
                            ->label('Horaires d’ouverture (français)')
                            ->rows(4)
                            ->maxLength(1000),
                        Textarea::make('opening_hours_ar')
                            ->label('أوقات العمل (arabe)')
                            ->rows(4)
                            ->maxLength(1000)
                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                        Textarea::make('garde_information_fr')
                            ->label('Information de garde (français)')
                            ->placeholder('Ex. : De garde cette semaine du … au …, 24h/24.')
                            ->rows(3)
                            ->maxLength(1000),
                        Textarea::make('garde_information_ar')
                            ->label('معلومات الحراسة (arabe)')
                            ->rows(3)
                            ->maxLength(1000)
                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                    ]),

                Section::make('Bandeau d’annonce (haut du site)')
                    ->description('Laissez vide pour afficher le message par défaut.')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('announcement_fr')
                            ->label('Annonce (français)')
                            ->maxLength(255),
                        TextInput::make('announcement_ar')
                            ->label('الإعلان (arabe)')
                            ->maxLength(255)
                            ->extraInputAttributes(['dir' => 'rtl', 'lang' => 'ar']),
                    ]),

                Section::make('Réseaux sociaux (facultatif)')
                    ->collapsed()
                    ->columns(2)
                    ->schema([
                        TextInput::make('facebook_url')->label('Facebook')->url()->maxLength(255)->prefixIcon(Heroicon::OutlinedLink),
                        TextInput::make('instagram_url')->label('Instagram')->url()->maxLength(255)->prefixIcon(Heroicon::OutlinedLink),
                        TextInput::make('tiktok_url')->label('TikTok')->url()->maxLength(255)->prefixIcon(Heroicon::OutlinedLink),
                        TextInput::make('youtube_url')->label('YouTube')->url()->maxLength(255)->prefixIcon(Heroicon::OutlinedLink),
                    ]),

                Section::make('Photo de la page d’accueil (facultatif)')
                    ->description('Une vraie photo de la pharmacie remplace l’illustration de la page d’accueil.')
                    ->collapsed()
                    ->schema([
                        Grid::make(1)->schema([
                            ImageUploadField::make('hero_image', 'branding')->label('Photo'),
                        ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Enregistrer')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->sticky(),
                ]),
        ]);
    }

    public function save(): void
    {
        $record = $this->getRecord();

        Gate::authorize('update', $record);

        $record->update($this->form->getState());

        $this->form->fill($record->refresh()->attributesToArray());

        Notification::make()
            ->success()
            ->title('Informations enregistrées')
            ->body('Les modifications sont visibles immédiatement sur le site.')
            ->send();
    }
}
