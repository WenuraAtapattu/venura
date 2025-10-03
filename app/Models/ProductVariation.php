<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductVariation extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'barcode',
        'price',
        'compare_at_price',
        'cost_per_item',
        'quantity',
        'track_inventory',
        'allow_backorder',
        'weight',
        'weight_unit',
        'length',
        'width',
        'height',
        'dimension_unit',
        'image',
        'additional_images',
        'is_visible',
        'is_digital',
        'is_active',
        'options',
        'custom_fields',
        'notes',
        'seo_title',
        'seo_description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'compare_at_price' => 'decimal:2',
        'cost_per_item' => 'decimal:2',
        'quantity' => 'integer',
        'allow_backorder' => 'boolean',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'additional_images' => 'array',
        'is_visible' => 'boolean',
        'is_digital' => 'boolean',
        'is_active' => 'boolean',
        'options' => 'array',
        'custom_fields' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'image_url',
        'additional_images_urls',
        'formatted_price',
        'formatted_compare_at_price',
        'in_stock',
        'stock_status',
    ];

    /**
     * Get the product that owns the variation.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the inventory items for the variation.
     */
    public function inventoryItems(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    /**
     * Get the image URL attribute.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        return Storage::url($this->image);
    }

    /**
     * Get the additional images URLs.
     */
    public function getAdditionalImagesUrlsAttribute(): array
    {
        if (empty($this->additional_images)) {
            return [];
        }

        return array_map(function ($image) {
            if (Str::startsWith($image, ['http://', 'https://'])) {
                return $image;
            }
            return Storage::url($image);
        }, $this->additional_images);
    }

    /**
     * Get the formatted price attribute.
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2);
    }

    /**
     * Get the formatted compare at price attribute.
     */
    public function getFormattedCompareAtPriceAttribute(): ?string
    {
        return $this->compare_at_price ? number_format($this->compare_at_price, 2) : null;
    }

    /**
     * Check if the variation is in stock.
     */
    public function getInStockAttribute(): bool
    {
        return $this->quantity > 0 || $this->allow_backorder;
    }

    /**
     * Get the stock status.
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->quantity > 0) {
            return 'in_stock';
        }

        if ($this->allow_backorder) {
            return 'available_on_backorder';
        }

        return 'out_of_stock';
    }

    /**
     * Scope a query to only include visible variations.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope a query to only include active variations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include in-stock variations.
     */
    public function scopeInStock($query)
    {
        return $query->where(function ($q) {
            $q->where('quantity', '>', 0)
              ->orWhere('allow_backorder', true);
        });
    }

    /**
     * Get the option value for a specific option name.
     */
    public function getOption(string $name)
    {
        return $this->options[$name] ?? null;
    }

    /**
     * Set an option value.
     */
    public function setOption(string $name, $value): self
    {
        $options = $this->options ?? [];
        $options[$name] = $value;
        $this->options = $options;
        return $this;
    }

    /**
     * Get the variation's name with options.
     */
    public function getNameWithOptions(): string
    {
        if (empty($this->options)) {
            return $this->name;
        }

        $options = [];
        foreach ($this->options as $name => $value) {
            $options[] = ucfirst($name) . ': ' . $value;
        }

        return $this->name . ' (' . implode(', ', $options) . ')';
    }

    /**
     * Check if the variation is on sale.
     */
    public function isOnSale(): bool
    {
        return !is_null($this->compare_at_price) && $this->compare_at_price > $this->price;
    }

    /**
     * Get the discount percentage.
     */
    public function getDiscountPercentage(): ?int
    {
        if (!$this->isOnSale()) {
            return null;
        }

        return (int) round((($this->compare_at_price - $this->price) / $this->compare_at_price) * 100);
    }

    /**
     * Get the variation's dimensions as a string.
     */
    public function getDimensions(): string
    {
        if (!$this->length || !$this->width || !$this->height) {
            return '';
        }

        return sprintf(
            '%s × %s × %s %s',
            $this->length,
            $this->width,
            $this->height,
            $this->dimension_unit
        );
    }

    /**
     * The "booting" method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Generate SKU if not provided
        static::creating(function ($variation) {
            if (empty($variation->sku) && $variation->product) {
                $baseSku = Str::upper(Str::substr($variation->product->name, 0, 3)) . '-';
                $count = static::where('product_id', $variation->product_id)->count() + 1;
                $variation->sku = $baseSku . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
