<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Products extends Model
{
    use LogsActivity;

    protected $fillable = [
        'cover',
        'name',
        'slug',
        'sku',
        'category',
        'origin',
        'lot_id',
        'processing_id',
        'price',
        'quantity',
        'unit',
        'weight_grams',
        'description',
        'details',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'integer',
        'quantity' => 'integer',
        'weight_grams' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Products $product) {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug((string) $product->name, $product->id);
            }
        });

        static::updating(function (Products $product) {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug((string) $product->name, $product->id);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = $base;
        $suffix = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn (Builder $query) => $query->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * Resolve gambar cover dari storage upload atau aset publik.
     */
    public function getImageUrlAttribute(): ?string
    {
        $cover = trim((string) $this->cover);

        if ($cover === '') {
            return null;
        }

        if (Str::startsWith($cover, ['http://', 'https://'])) {
            return $cover;
        }

        if (is_file(public_path($cover))) {
            return asset($cover);
        }

        return Storage::url($cover);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->price, 0, ',', '.');
    }

    public function getIsInStockAttribute(): bool
    {
        return (int) $this->quantity > 0;
    }

    public function lot()
    {
        return $this->belongsTo(CoffeeLot::class, 'lot_id');
    }

    public function processing()
    {
        return $this->belongsTo(CoffeeProcessing::class, 'processing_id');
    }

    public function cooperativeIntake()
    {
        return $this->hasOne(WarehouseIntake::class, 'product_id');
    }

    /**
     * Berat satu unit produk dalam kilogram (dipakai untuk sinkronisasi stok lot).
     */
    public function unitWeightKg(): float
    {
        $grams = (int) ($this->weight_grams ?: 1000);

        return max(0.001, $grams / 1000);
    }
}
