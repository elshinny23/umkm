<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use ResolvesMedia;

    protected $fillable = [
        'category_id', 'name', 'slug', 'short_description', 'description', 'specifications',
        'price', 'unit', 'min_order', 'allow_custom_size', 'min_size', 'max_size',
        'estimated_days', 'image', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'specifications' => 'array',
            'price' => 'integer',
            'min_order' => 'integer',
            'allow_custom_size' => 'boolean',
            'min_size' => 'float',
            'max_size' => 'float',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Menambahkan reviews_avg_rating & reviews_count (hanya ulasan yang ditayangkan). */
    public function scopeWithRating(Builder $query): Builder
    {
        return $query
            ->withAvg(['reviews as reviews_avg_rating' => fn ($q) => $q->where('is_published', true)], 'rating')
            ->withCount(['reviews as reviews_count' => fn ($q) => $q->where('is_published', true)]);
    }

    /** Satuan yang tampil di label harga: untuk produk ukuran custom harganya per m². */
    public function getPriceUnitAttribute(): string
    {
        return $this->allow_custom_size ? 'm²' : $this->unit;
    }

    /**
     * Harga SATU buah pada ukuran tertentu (dalam sentimeter bulat), dibulatkan ke rupiah.
     * Harga produk = harga per 1 m² (1 x 1 m). Contoh harga 25.000: 2 x 1 m = 50.000, 1,5 x 2 m = 75.000.
     * Memakai bilangan bulat (cm) agar ukuran desimal tidak menghasilkan selisih pembulatan float.
     */
    public function unitPrice(?int $widthCm = null, ?int $heightCm = null): int
    {
        if (! $this->allow_custom_size || ! $widthCm || ! $heightCm) {
            return (int) $this->price;
        }

        return intdiv(((int) $this->price) * $widthCm * $heightCm + 5000, 10000);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->mediaUrl($this->image);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
