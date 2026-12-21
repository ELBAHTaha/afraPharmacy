<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\PlainTextBlocks;
use Database\Factories\HealthTipFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * General health advice ("Conseils santé"), written or approved by the pharmacy.
 */
#[Fillable([
    'slug',
    'title_fr',
    'title_ar',
    'summary_fr',
    'summary_ar',
    'body_fr',
    'body_ar',
    'icon',
    'is_published',
    'is_featured',
    'sort_order',
])]
class HealthTip extends Model
{
    /** @use HasFactory<HealthTipFactory> */
    use HasFactory, HasTranslations;

    /**
     * Icons available for health tips (files in resources/svg/ui).
     *
     * @var array<string, string>
     */
    public const array ICONS = [
        'heart-pulse' => 'Cœur / santé',
        'sun' => 'Soleil',
        'thermometer' => 'Thermomètre / fièvre',
        'pill' => 'Médicament',
        'leaf' => 'Feuille / naturel',
        'baby' => 'Bébé',
        'droplets' => 'Gouttes / hydratation',
        'moon' => 'Lune / Ramadan',
        'shield-check' => 'Protection',
        'stethoscope' => 'Stéthoscope',
        'hand-heart' => 'Bien-être',
        'sparkles' => 'Soins / beauté',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'icon' => 'heart-pulse',
        'is_published' => true,
        'is_featured' => false,
        'sort_order' => 0,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (HealthTip $tip): void {
            if (blank($tip->slug)) {
                $tip->slug = static::uniqueSlug($tip->title_fr, $tip->getKey());
            }
        });
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    public function title(?string $locale = null): string
    {
        return (string) $this->translate('title', $locale);
    }

    public function summary(?string $locale = null): string
    {
        return (string) $this->translate('summary', $locale);
    }

    /**
     * The advice text as paragraphs and bullet lists.
     *
     * @return list<array{type: 'paragraph', text: string}|array{type: 'list', items: list<string>}>
     */
    public function bodyBlocks(?string $locale = null): array
    {
        return PlainTextBlocks::parse($this->translate('body', $locale));
    }

    public function iconName(): string
    {
        return array_key_exists($this->icon, self::ICONS) ? $this->icon : 'heart-pulse';
    }

    public static function uniqueSlug(?string $source, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug((string) $source), 150, '') ?: 'conseil';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
