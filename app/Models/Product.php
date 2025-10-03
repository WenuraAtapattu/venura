<?php

namespace App\Models;

use App\Models\MongoDB\Product as MongoProduct;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = '_id';
    
    /**
     * The "type" of the primary key ID.
     *
     * @var string
     */
    protected $keyType = 'string';
    
    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'compare_price',
        'cost_per_item',
        'sku',
        'barcode',
        'quantity',
        'image',
        'gallery',
        'is_visible',
        'is_featured',
        'is_bestseller',
        'is_new',
        'has_variations',
        'seo_title',
        'seo_description',
        'weight',
        'dimensions',
        'category_id',
        'brand_id',
        'tax_class',
        'tax_status',
        'stock_status',
        'backorders',
        'sold_individually',
        'width',
        'height',
        'length',
        'weight_unit',
        'dimension_unit',
        'min_purchase_quantity',
        'max_purchase_quantity',
        'grouped_products',
        'upsell_products',
        'cross_sell_products',
        'purchase_note',
        'menu_order',
        'reviews_allowed',
        'average_rating',
        'rating_count',
        'total_sales',
        'virtual',
        'downloadable',
        'downloads',
        'download_limit',
        'download_expiry',
        'external_url',
        'button_text',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_per_item' => 'decimal:2',
        'quantity' => 'integer',
        'is_visible' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new' => 'boolean',
        'has_variations' => 'boolean',
        'gallery' => 'array',
        'grouped_products' => 'array',
        'upsell_products' => 'array',
        'cross_sell_products' => 'array',
        'downloads' => 'array',
        'reviews_allowed' => 'boolean',
        'average_rating' => 'float',
        'rating_count' => 'integer',
        'total_sales' => 'integer',
        'virtual' => 'boolean',
        'downloadable' => 'boolean',
        'sold_individually' => 'boolean',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'formatted_price',
        'has_discount',
        'discount_percentage',
        'in_stock',
        'stock_quantity',
        'primary_image',
        'gallery_images',
    ];

    /**
     * Get the category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The categories that belong to the product.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_product')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    /**
     * Get the primary category of the product.
     */
    public function primaryCategory()
    {
        return $this->categories()->wherePivot('is_primary', true)->first();
    }

    /**
     * Get the brand that owns the product.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the product variations.
     */
    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class);
    }

    /**
     * Get the product attributes.
     */
    public function attributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_attribute')
            ->withPivot('value')
            ->withTimestamps();
    }

    /**
     * Get the product reviews.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Get the product's inventory.
     */
    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    /**
     * Get the product's meta data.
     */
    public function meta(): HasMany
    {
        return $this->hasMany(ProductMeta::class);
    }

    /**
     * Get the product's tags.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tag');
    }

    /**
     * Get the product's related products.
     */
    public function relatedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_related', 'product_id', 'related_product_id');
    }

    /**
     * Get the product's cross-sell products.
     */
    public function crossSellProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_cross_sell', 'product_id', 'cross_sell_product_id');
    }

    /**
     * Get the product's up-sell products.
     */
    public function upSellProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_up_sell', 'product_id', 'up_sell_product_id');
    }

    /**
     * Get the product's wishlist users.
     */
    public function wishlistUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlist');
    }

    /**
     * Get the product's order items.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the product's downloads.
     */
    public function downloadFiles(): HasMany
    {
        return $this->hasMany(ProductDownload::class);
    }

    /**
     * Get the product's attributes for variations.
     */
    public function variationAttributes(): BelongsToMany
    {
        return $this->belongsToMany(Attribute::class, 'product_variation_attributes')
            ->withPivot('value')
            ->withTimestamps();
    }

    /**
     * Get the product's default attributes.
     */
    public function defaultAttributes(): HasMany
    {
        return $this->hasMany(ProductDefaultAttribute::class);
    }

    /**
     * Get the product's grouped products.
     */
    public function groupedProducts(): HasMany
    {
        return $this->hasMany(GroupedProduct::class, 'parent_id');
    }

    /**
     * Get the formatted price attribute.
     */
    public function getFormattedPriceAttribute(): string
    {
        return '₹' . number_format($this->price, 2);
    }

    /**
     * Check if the product has a discount.
     */
    public function getHasDiscountAttribute(): bool
    {
        return $this->compare_price > 0 && $this->compare_price > $this->price;
    }

    /**
     * Get the discount percentage.
     */
    public function getDiscountPercentageAttribute(): ?int
    {
        if (!$this->has_discount) {
            return null;
        }

        return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    /**
     * Check if the product is in stock.
     */
    public function getInStockAttribute(): bool
    {
        return $this->quantity > 0 || $this->backorders === 'allow';
    }

    /**
     * Get the stock quantity.
     */
    public function getStockQuantityAttribute(): int
    {
        return $this->quantity;
    }

    /**
     * Get the primary image URL.
     */
    public function getPrimaryImageAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/placeholder-product.png');
    }

    /**
     * Get the gallery images URLs.
     */
    public function getGalleryImagesAttribute(): array
    {
        if (empty($this->gallery)) {
            return [];
        }

        return array_map(function ($image) {
            return asset('storage/' . $image);
        }, $this->gallery);
    }

    /**
     * Scope a query to only include visible products.
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope a query to only include featured products.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to only include bestseller products.
     */
    public function scopeBestsellers($query)
    {
        return $query->where('is_bestseller', true);
    }

    /**
     * Scope a query to only include new products.
     */
    public function scopeNewArrivals($query)
    {
        return $query->where('is_new', true);
    }

    /**
     * Scope a query to only include products in stock.
     */
    public function scopeInStock($query)
    {
        return $query->where('quantity', '>', 0);
    }

    /**
     * Scope a query to only include products on sale.
     */
    public function scopeOnSale($query)
    {
        return $query->whereColumn('compare_price', '>', 'price')
            ->where('compare_price', '>', 0);
    }

    /**
     * The "booting" method of the model.
     */
    protected static function boot()
    {
        parent::boot();

        // Generate slug from name when creating a new product
        static::creating(function ($product) {
            $product->slug = $product->createSlug($product->name);
        });

        // Update slug when name is updated
        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = $product->createSlug($product->name);
            }
        });

        // Sync with MongoDB when product is saved or updated
        static::saved(function ($product) {
            if (config('database.mongodb.enabled')) {
                $product->syncToMongoDB();
            }
        });

        // Delete from MongoDB when product is deleted
        static::deleted(function ($product) {
            if (config('database.mongodb.enabled')) {
                $product->deleteFromMongoDB();
            }
        });
    }

    /**
     * Create a slug from the product name.
     */
    private function createSlug(string $name): string
    {
        $slug = Str::slug($name);
        $count = static::where('slug', 'LIKE', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    /**
     * Sync the product with MongoDB.
     */
    public function syncToMongoDB(): void
    {
        $mongoProduct = \App\Models\MongoDB\Product::updateOrCreate(
            ['product_id' => $this->id],
            $this->toArray()
        );
    }

    /**
     * Delete the product from MongoDB.
     */
    public function deleteFromMongoDB(): void
    {
        \App\Models\MongoDB\Product::where('product_id', $this->id)->delete();
    }
}
