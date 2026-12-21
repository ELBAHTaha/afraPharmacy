<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\PublicImage;
use App\Support\WhatsApp;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Single-row table holding the pharmacy's public information.
 */
#[Fillable([
    'pharmacy_name',
    'pharmacist_name_fr',
    'pharmacist_name_ar',
    'announcement_fr',
    'announcement_ar',
    'address_fr',
    'address_ar',
    'phone',
    'whatsapp_number',
    'email',
    'opening_hours_fr',
    'opening_hours_ar',
    'garde_information_fr',
    'garde_information_ar',
    'google_maps_url',
    'logo',
    'hero_image',
    'facebook_url',
    'instagram_url',
    'tiktok_url',
    'youtube_url',
])]
class PharmacySetting extends Model
{
    use HasTranslations;

    public const string CACHE_KEY = 'pharmacy.settings';

    protected static function booted(): void
    {
        static::saving(function (PharmacySetting $settings): void {
            $settings->whatsapp_number = WhatsApp::normalizeNumber($settings->whatsapp_number);
        });

        static::updated(function (PharmacySetting $settings): void {
            foreach (['logo', 'hero_image'] as $imageAttribute) {
                if ($settings->wasChanged($imageAttribute)) {
                    PublicImage::delete($settings->getOriginal($imageAttribute));
                }
            }
        });

        static::saved(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * The settings row, cached until it is saved again.
     */
    public static function current(): self
    {
        // Only plain arrays are cached (the cache refuses to unserialize objects).
        $attributes = Cache::rememberForever(
            self::CACHE_KEY,
            fn () => static::row()->getAttributes(),
        );

        return (new static)->newFromBuilder($attributes);
    }

    /**
     * The single settings row, created with the database defaults when it does not exist yet.
     */
    public static function row(): self
    {
        return static::query()->find(1) ?? static::query()->forceCreate(['id' => 1])->fresh();
    }

    public function pharmacistName(?string $locale = null): ?string
    {
        return $this->translate('pharmacist_name', $locale);
    }

    public function address(?string $locale = null): ?string
    {
        return $this->translate('address', $locale);
    }

    public function openingHours(?string $locale = null): ?string
    {
        return $this->translate('opening_hours', $locale);
    }

    public function gardeInformation(?string $locale = null): ?string
    {
        return $this->translate('garde_information', $locale);
    }

    public function announcement(?string $locale = null): ?string
    {
        return $this->translate('announcement', $locale);
    }

    public function logoUrl(): ?string
    {
        return PublicImage::url($this->logo);
    }

    public function heroImageUrl(): ?string
    {
        return PublicImage::url($this->hero_image);
    }

    public function hasWhatsApp(): bool
    {
        return filled($this->whatsapp_number);
    }

    public function whatsappUrl(string $message): string
    {
        return WhatsApp::url($this->whatsapp_number, $message);
    }

    /**
     * Moroccan numbers are dialled in international format, so the link also works from abroad.
     */
    public function phoneUrl(): ?string
    {
        $digits = WhatsApp::normalizeNumber($this->phone);

        if ($digits === null) {
            return null;
        }

        return str_starts_with($digits, '212') ? "tel:+{$digits}" : "tel:{$digits}";
    }

    /**
     * Google Maps embed (no API key required), pinned on the coordinates of the Google Maps link
     * when it has them, otherwise searched from the address.
     */
    public function mapEmbedUrl(?string $locale = null): ?string
    {
        $coordinates = $this->mapCoordinates();

        if ($coordinates !== null) {
            return 'https://maps.google.com/maps?'.http_build_query([
                'q' => "{$coordinates['latitude']},{$coordinates['longitude']}",
                'hl' => $locale ?? 'fr',
                'z' => 17,
                'output' => 'embed',
            ]);
        }

        $address = $this->address('fr');

        if (blank($address)) {
            return null;
        }

        return 'https://maps.google.com/maps?'.http_build_query([
            'q' => "{$this->pharmacy_name}, {$address}",
            'hl' => $locale ?? 'fr',
            'z' => 16,
            'output' => 'embed',
        ]);
    }

    /**
     * Coordinates found in the Google Maps link. The place marker (!3d…!4d…) is preferred over the
     * view centre (@lat,lng), which Google shifts to make room for its side panel.
     * Short "maps.app.goo.gl" links carry no coordinates.
     *
     * @return array{latitude: string, longitude: string}|null
     */
    public function mapCoordinates(): ?array
    {
        if (blank($this->google_maps_url)) {
            return null;
        }

        $url = urldecode($this->google_maps_url);
        $number = '(-?\d{1,3}(?:\.\d+)?)';

        foreach (["/!3d{$number}!4d{$number}/", "/[?&](?:q|query)={$number},\s*{$number}/", "/@{$number},{$number}/"] as $pattern) {
            if (preg_match($pattern, $url, $matches) === 1) {
                return ['latitude' => $matches[1], 'longitude' => $matches[2]];
            }
        }

        return null;
    }

    /**
     * Link opening Google Maps (directions) for the pharmacy.
     */
    public function directionsUrl(): ?string
    {
        if (filled($this->google_maps_url)) {
            return $this->google_maps_url;
        }

        $address = $this->address('fr');

        return filled($address)
            ? 'https://www.google.com/maps/search/?'.http_build_query(['api' => 1, 'query' => "{$this->pharmacy_name}, {$address}"])
            : null;
    }

    /**
     * @return array<string, string>
     */
    public function socialLinks(): array
    {
        return array_filter([
            'facebook' => $this->facebook_url,
            'instagram' => $this->instagram_url,
            'tiktok' => $this->tiktok_url,
            'youtube' => $this->youtube_url,
        ]);
    }

    /**
     * Information the pharmacy still has to provide, shown as a reminder in the admin dashboard.
     *
     * @return list<string>
     */
    public function missingInformation(): array
    {
        $required = [
            'whatsapp_number' => 'Numéro WhatsApp',
            'phone' => 'Téléphone',
            'address_fr' => 'Adresse (français)',
            'address_ar' => 'Adresse (arabe)',
            'opening_hours_fr' => 'Horaires (français)',
            'opening_hours_ar' => 'Horaires (arabe)',
            'garde_information_fr' => 'Information de garde (français)',
            'garde_information_ar' => 'Information de garde (arabe)',
        ];

        return array_values(array_filter(
            $required,
            fn (string $attribute) => blank($this->getAttribute($attribute)),
            ARRAY_FILTER_USE_KEY,
        ));
    }
}
