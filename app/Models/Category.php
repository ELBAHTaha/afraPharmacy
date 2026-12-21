<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\PublicImage;
use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use LogicException;

#[Fillable([
    'slug',
    'name_fr',
    'name_ar',
    'description_fr',
    'description_ar',
    'icon',
    'image',
    'is_active',
    'sort_order',
])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, HasTranslations;

    public const string CACHE_KEY = 'catalogue.active_categories';

    /**
     * Icons available for categories (files in resources/svg/ui).
     *
     * @var array<string, string>
     */
    public const array ICONS = [
        'sparkles' => 'Soins / beauté',
        'droplets' => 'Gouttes / hygiène',
        'baby' => 'Bébé',
        'pill' => 'Gélule',
        'leaf' => 'Feuille / naturel',
        'stethoscope' => 'Stéthoscope',
        'thermometer' => 'Thermomètre',
        'heart-pulse' => 'Cœur / santé',
        'hand-heart' => 'Bien-être',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Category $category): void {
            if (blank($category->slug)) {
                $category->slug = static::uniqueSlug($category->name_fr);
            }
        });

        static::deleting(function (Category $category): void {
            if ($category->isCore()) {
                throw new LogicException('Les catégories principales ne peuvent pas être supprimées.');
            }

            if ($category->products()->exists()) {
                throw new LogicException('Cette catégorie contient encore des produits.');
            }
        });

        static::updated(function (Category $category): void {
            if ($category->wasChanged('image')) {
                PublicImage::delete($category->getOriginal('image'));
            }
        });

        static::deleted(fn (Category $category) => PublicImage::delete($category->image));

        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Only categories visible on the public website.
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Active categories for menus and filters, cached until a category changes.
     *
     * @return Collection<int, Category>
     */
    public static function activeForNavigation(): Collection
    {
        // Only plain arrays are cached (the cache refuses to unserialize objects).
        $rows = Cache::rememberForever(
            self::CACHE_KEY,
            fn () => static::query()->active()->ordered()->get()->map->getAttributes()->all(),
        );

        return static::hydrate($rows);
    }

    public function isCore(): bool
    {
        return in_array($this->getOriginal('slug') ?? $this->slug, config('pharmacy.core_categories'), true);
    }

    public function name(?string $locale = null): string
    {
        return (string) $this->translate('name', $locale);
    }

    public function description(?string $locale = null): ?string
    {
        return $this->translate('description', $locale);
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
        $base = Str::slug((string) $source) ?: 'categorie';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
