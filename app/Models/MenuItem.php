<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    public const STATUSES = ['visible', 'hidden', 'sold_out', 'draft', 'needs_review'];

    protected $fillable = [
        'category_id', 'slug', 'name', 'name2', 'description', 'price',
        'image', 'alt', 'status', 'review_clue', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'sort_order' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ItemVariant::class)->orderBy('sort_order')->orderBy('id');
    }

    public function heroSlides(): HasMany
    {
        return $this->hasMany(HeroSlide::class);
    }

    public function drinkSlides(): HasMany
    {
        return $this->hasMany(DrinkSlide::class);
    }

    public function featuredItems(): HasMany
    {
        return $this->hasMany(FeaturedItem::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', 'visible');
    }

    /** الأصناف التي تظهر للزائر (الظاهرة + نفدت الكمية). */
    public function scopePublic(Builder $query): Builder
    {
        return $query->whereIn('status', ['visible', 'sold_out']);
    }

    public function scopeNeedsReview(Builder $query): Builder
    {
        return $query->where('status', 'needs_review');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function statusLabel(): string
    {
        return [
            'visible' => 'ظاهر',
            'hidden' => 'مخفي',
            'sold_out' => 'نفدت الكمية',
            'draft' => 'مسودة',
            'needs_review' => 'بانتظار المراجعة',
        ][$this->status] ?? $this->status;
    }
}
