<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\PublicImage;
use App\Support\WhatsApp;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

#[Fillable([
    'category_id',
    'slug',
    'name_fr',
    'name_ar',
    'description_fr',
    'description_ar',
    'price',
    'image',
    'is_published',
    'is_featured',
    'is_demo',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasTranslations;

    public const string DEMO_CACHE_KEY = 'catalogue.has_demo_products';

    /**
     * Same defaults as the database columns: a new product starts as an unpublished draft.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_published' => false,
        'is_featured' => false,
        'is_demo' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'is_demo' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug($product->name_fr, $product->getKey());
            }
        });

        static::updated(function (Product $product): void {
            if ($product->wasChanged('image')) {
                PublicImage::delete($product->getOriginal('image'));
            }
        });

        static::deleted(fn (Product $product) => PublicImage::delete($product->image));

        static::saved(fn () => Cache::forget(self::DEMO_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::DEMO_CACHE_KEY));
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Products visible on the public website: published, in a visible category.
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)
            ->whereHas('category', fn (Builder $category) => $category->where('is_active', true));
    }

    #[Scope]
    protected function featured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /**
     * Search the French and Arabic names (and descriptions).
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

        $query->where(function (Builder $query) use ($like): void {
            $query->where('name_fr', 'like', $like)
                ->orWhere('name_ar', 'like', $like)
                ->orWhere('description_fr', 'like', $like)
                ->orWhere('description_ar', 'like', $like);
        });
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

    public function hasPrice(): bool
    {
        return $this->price !== null;
    }

    /**
     * The price with its currency, or « Prix sur demande » when the pharmacy has not set one.
     */
    public function formattedPrice(?string $locale = null): string
    {
        $locale ??= App::getLocale();

        if (! $this->hasPrice()) {
            return __('site.product.price_on_request', locale: $locale);
        }

        $amount = (float) $this->price;
        $decimals = fmod($amount, 1.0) === 0.0 ? 0 : 2;
        $number = Number::format($amount, precision: $decimals, locale: 'fr');

        return $locale === 'ar' ? "{$number} درهم" : "{$number} MAD";
    }

    /**
     * Pre-filled WhatsApp enquiry for this product.
     */
    public function whatsappUrl(PharmacySetting $settings, ?string $locale = null): string
    {
        $locale ??= App::getLocale();

        $message = __($this->hasPrice() ? 'site.whatsapp.product_message' : 'site.whatsapp.product_message_without_price', [
            'name' => $this->name($locale),
            'price' => $this->formattedPrice($locale),
            'pharmacy' => $settings->pharmacy_name,
            'url' => route('products.show', ['locale' => $locale, 'product' => $this]),
        ], $locale);

        return WhatsApp::url($settings->whatsapp_number, $message);
    }

    public static function uniqueSlug(?string $source, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug((string) $source), 160, '') ?: 'produit';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
