<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\PlainTextBlocks;
use App\Support\PublicImage;
use Database\Factories\PreparationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A preparation made by the pharmacy (mycosis, eczema, ...), with its own page on the website.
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
    'image',
    'is_published',
    'sort_order',
])]
class Preparation extends Model
{
    /** @use HasFactory<PreparationFactory> */
    use HasFactory, HasTranslations;

    /**
     * Icons available for preparations (files in resources/svg/ui).
     *
     * @var array<string, string>
     */
    public const array ICONS = [
        'leaf' => 'Feuille / naturel',
        'shield-check' => 'Protection',
        'hand-heart' => 'Peau / bien-être',
        'smile' => 'Visage',
        'droplets' => 'Gouttes / cheveux',
        'sparkles' => 'Soins / beauté',
        'baby' => 'Bébé',
        'sun' => 'Soleil',
        'pill' => 'Médicament',
        'stethoscope' => 'Stéthoscope',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'icon' => 'leaf',
        'is_published' => true,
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
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Preparation $preparation): void {
            if (blank($preparation->slug)) {
                $preparation->slug = static::uniqueSlug($preparation->title_fr, $preparation->getKey());
            }
        });

        static::updated(function (Preparation $preparation): void {
            if ($preparation->wasChanged('image')) {
                PublicImage::delete($preparation->getOriginal('image'));
            }
        });

        static::deleted(fn (Preparation $preparation) => PublicImage::delete($preparation->image));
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
     * The page text as paragraphs and bullet lists.
     *
     * @return list<array{type: 'paragraph', text: string}|array{type: 'list', items: list<string>}>
     */
    public function bodyBlocks(?string $locale = null): array
    {
        return PlainTextBlocks::parse($this->translate('body', $locale));
    }

    public function imageUrl(): ?string
    {
        return PublicImage::url($this->image);
    }

    public function iconName(): string
    {
        return array_key_exists($this->icon, self::ICONS) ? $this->icon : 'leaf';
    }

    public static function uniqueSlug(?string $source, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug((string) $source), 150, '') ?: 'preparation';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
