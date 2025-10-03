<?php

namespace App\Models\MongoDB;

use App\Models\Product as MysqlProduct;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Jenssegers\Mongodb\Relations\BelongsTo;
use Jenssegers\Mongodb\Relations\HasMany;
use Jenssegers\Mongodb\Relations\BelongsToMany;

class Product extends BaseModel
{
    /**
     * The collection associated with the model.
     *
     * @var string
     */
    protected $collection = 'products';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'mysql_id',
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
        'width',
        'height',
        'length',
        'weight_unit',
        'dimension_unit',
        'min_purchase_quantity',
        'max_purchase_quantity',
        'category_id',
        'brand_id',
        'tax_class',
        'tax_status',
        'stock_status',
        'backorders',
        'sold_individually',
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
        'attributes',
        'default_attributes',
        'variations',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'price' => 'float',
        'compare_price' => 'float',
        'cost_per_item' => 'float',
        'quantity' => 'integer',
        'min_purchase_quantity' => 'integer',
        'max_purchase_quantity' => 'integer',
        'menu_order' => 'integer',
        'rating_count' => 'integer',
        'total_sales' => 'integer',
        'download_limit' => 'integer',
        'weight' => 'float',
        'width' => 'float',
        'height' => 'float',
        'length' => 'float',
        'average_rating' => 'float',
        'is_visible' => 'boolean',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new' => 'boolean',
        'has_variations' => 'boolean',
        'reviews_allowed' => 'boolean',
        'virtual' => 'boolean',
        'downloadable' => 'boolean',
        'sold_individually' => 'boolean',
        'grouped_products' => 'array',
        'upsell_products' => 'array',
        'cross_sell_products' => 'array',
        'downloads' => 'array',
        'gallery' => 'array',
        'attributes' => 'array',
        'default_attributes' => 'array',
        'variations' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'download_expiry' => 'datetime'
    ];

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            // If this is a new document, sync it back to MySQL
            if (isset($model->mysql_id)) {
                try {
                    $mysqlProduct = MysqlProduct::find($model->mysql_id);
                    if ($mysqlProduct) {
                        // Convert MongoDB document to MySQL compatible format
                        $attributes = $model->toArray();
                        
                        // Remove MongoDB specific fields
                        unset($attributes['_id'], $attributes['mysql_id']);
                        
                        $mysqlProduct->fill($attributes);
                        $mysqlProduct->save();
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to sync MongoDB Product to MySQL: ' . $e->getMessage());
                }
            }
        });
        
        static::deleted(function ($model) {
            if (isset($model->mysql_id)) {
                try {
                    $mysqlProduct = MysqlProduct::find($model->mysql_id);
                    if ($mysqlProduct) {
                        $mysqlProduct->delete();
                    }
                } catch (\Exception $e) {
                    \Log::error('Failed to delete MySQL Product: ' . $e->getMessage());
                }
            }
        });
    }

    /**
     * Get the MySQL product that owns this MongoDB product.
     *
     * @return \Jenssegers\Mongodb\Relations\BelongsTo
     */
    public function mysqlProduct()
    {
        return $this->belongsTo(MysqlProduct::class, 'mysql_id');
    }

    /**
     * Get the product's image URL.
     *
     * @return string
     */
    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return asset('images/placeholder.jpg');
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        return Storage::disk('public')->url($this->image);
    }

    /**
     * Get the product's gallery image URLs.
     *
     * @return array
     */
    public function getGalleryUrlsAttribute()
    {
        if (empty($this->gallery)) {
            return [];
        }

        return array_map(function ($image) {
            if (filter_var($image, FILTER_VALIDATE_URL)) {
                return $image;
            }
            return Storage::disk('public')->url($image);
        }, $this->gallery);
    }

    /**
     * Get the product's formatted price.
     *
     * @return string
     */
    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->price, 2);
    }

    /**
     * Get the product's formatted compare price.
     *
     * @return string|null
     */
    public function getFormattedComparePriceAttribute()
    {
        return $this->compare_price ? '₹' . number_format($this->compare_price, 2) : null;
    }

    /**
     * Check if the product is in stock.
     *
     * @return bool
     */
    public function getInStockAttribute()
    {
        if ($this->manage_stock) {
            return $this->stock_quantity > 0 || $this->backorders === 'allow';
        }
        return true;
    }

    /**
     * Get the product's stock status.
     *
     * @return string
     */
    public function getStockStatusAttribute()
    {
        if (!$this->in_stock) {
            return 'outofstock';
        }

        if ($this->stock_quantity <= $this->low_stock_threshold) {
            return 'lowstock';
        }

        return 'instock';
    }

    /**
     * Check if the product is on sale.
     *
     * @return bool
     */
    public function isOnSale()
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    /**
     * Get the discount percentage if on sale.
     *
     * @return int|null
     */
    public function getDiscountPercentage()
    {
        if ($this->isOnSale()) {
            return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
        }
        return null;
    }

    /**
     * Get the product's categories.
     *
     * @return \Jenssegers\Mongodb\Relations\BelongsToMany
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, null, 'product_ids', 'category_ids');
    }

    /**
     * Get the product's brand.
     *
     * @return \Jenssegers\Mongodb\Relations\BelongsTo
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the product's attributes.
     *
     * @return \Jenssegers\Mongodb\Relations\HasMany
     */
    public function productAttributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    /**
     * Get the product's variations.
     *
     * @return \Jenssegers\Mongodb\Relations\HasMany
     */
    public function productVariations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    /**
     * Get the product's reviews.
     *
     * @return \Jenssegers\Mongodb\Relations\HasMany
     */
    /**
     * Get the product's reviews.
     *
     * @return \Jenssegers\Mongodb\Relations\HasMany
     */
    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Scope a query to only include visible products.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    /**
     * Scope a query to only include featured products.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope a query to only include products in stock.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopeInStock($query)
    {
        return $query->where('stock_status', 'instock')
                    ->orWhere('stock_status', 'lowstock');
    }

    /**
     * Scope a query to only include products on sale.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopeOnSale($query)
    {
        return $query->where('sale_price', '>', 0)
                    ->where('sale_price', '<', \DB::raw('price'));
    }

    /**
     * Get the product's average rating.
     *
     * @return float
     */
    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    /**
     * Get the product's review count.
     *
     * @return int
     */
    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }
    
    /**
     * Get the number of reviews for the product.
     *
     * @return int
     */
    public function getReviewsCountAttribute()
    {
        if (!array_key_exists('reviews_count', $this->attributes)) {
            $this->attributes['reviews_count'] = $this->reviews()->count();
        }
        return $this->attributes['reviews_count'];
    }
    
    /**
     * Get the product's categories as a formatted string.
     *
     * @param  string  $separator
     * @return string
     */

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'is_new' => 'boolean',
        'has_variations' => 'boolean',
        'gallery' => 'array',
        'grouped_products' => 'array',
        'upsell_products' => 'array',
        'cross_sell_products' => 'array'
        'downloads' => 'array',
        'reviews_allowed' => 'boolean',
        'average_rating' => 'float',
        'rating_count' => 'integer',
        'total_sales' => 'integer',
        'virtual' => 'boolean',
        'downloadable' => 'boolean',
        'sold_individually' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'variations' => 'array',
        'attributes' => 'array',
        'default_attributes' => 'array',
        'related_ids' => 'array',
        'tags' => 'array',
    ];

    protected $appends = [
        'image_url',
        'gallery_urls',
        'formatted_price',
        'formatted_compare_price',
        'in_stock',
        'stock_status',
    ];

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
     * Get the gallery images URLs.
     */
    public function getGalleryUrlsAttribute(): array
    {
        if (empty($this->gallery)) {
            return [];
        }

        return array_map(function ($image) {
            if (Str::startsWith($image, ['http://', 'https://'])) {
                return $image;
            }
            return Storage::url($image);
        }, $this->gallery);
    }

    /**
     * Get the formatted price attribute.
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2);
    }

    /**
     * Get the formatted compare price attribute.
     */
    public function getFormattedComparePriceAttribute(): ?string
    {
        return $this->compare_price ? number_format($this->compare_price, 2) : null;
    }

    /**
     * Check if the product is in stock.
     */
    public function getInStockAttribute(): bool
    {
        if ($this->has_variations && !empty($this->variations)) {
            return collect($this->variations)->contains('in_stock', true);
        }
        return $this->quantity > 0 || $this->backorders === 'allow';
    }

    /**
     * Get the stock status.
     */
    public function getStockStatusAttribute(): string
    {
        if ($this->has_variations && !empty($this->variations)) {
            $inStock = collect($this->variations)->contains('in_stock', true);
            return $inStock ? 'in_stock' : 'out_of_stock';
        }

        if ($this->quantity > 0) {
            return 'in_stock';
        }

        if ($this->backorders === 'allow') {
            return 'on_backorder';
        }

        return 'out_of_stock';
    }

    /**
     * Check if the product is on sale.
     */
    public function isOnSale(): bool
    {
        return !is_null($this->compare_price) && $this->compare_price > $this->price;
    }

    /**
     * Get the discount percentage.
     */
    public function getDiscountPercentage(): ?int
    {
        if (!$this->isOnSale()) {
            return null;
        }

        return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    /**
     * Get the product's categories.
     */
    public function categories()
    {
        return $this->belongsToMany(\App\Models\Category::class, 'category_product', 'product_id', 'category_id');
    }

    /**
     * Get the product's brand.
     */
    public function brand()
    {
        return $this->belongsTo(\App\Models\Brand::class);
    }

    /**
     * Get the product's attributes.
     */
    public function productAttributes()
    {
        return $this->hasMany(\App\Models\ProductAttribute::class);
    }

    /**
     * Get the product's variations.
     */
    public function productVariations()
    {
        return $this->hasMany(\App\Models\ProductVariation::class);
    }

    /**
     * Get the product's reviews.
     *
     * @return \Jenssegers\Mongodb\Relations\HasMany
     */
    public function reviews()
    {
        return $this->hasMany(\App\Models\Review::class, 'product_id', 'mysql_id');
    }

    /**
     * Sync the product with its MySQL counterpart.
     */
    public function syncWithMysql(\App\Models\Product $product): void
    {
        $this->product_id = $product->id;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->description = $product->description;
        $this->short_description = $product->short_description;
        $this->price = $product->price;
        $this->compare_price = $product->compare_price;
        $this->cost_per_item = $product->cost_per_item;
        $this->sku = $product->sku;
        $this->barcode = $product->barcode;
        $this->quantity = $product->quantity;
        $this->image = $product->image;
        $this->gallery = $product->gallery;
        $this->is_visible = $product->is_visible;
        $this->is_featured = $product->is_featured;
        $this->is_bestseller = $product->is_bestseller;
        $this->is_new = $product->is_new;
        $this->has_variations = $product->has_variations;
        
        // Sync variations if they exist
        if ($product->relationLoaded('variations')) {
            $this->variations = $product->variations->map(function ($variation) {
                return [
                    'id' => $variation->id,
                    'name' => $variation->name,
                    'sku' => $variation->sku,
                    'price' => $variation->price,
                    'compare_at_price' => $variation->compare_at_price,
                    'quantity' => $variation->quantity,
                    'in_stock' => $variation->quantity > 0,
                    'options' => $variation->options,
                    'image' => $variation->image,
                ];
            })->toArray();
        }
        
        $this->save();
    }

    /**
     * Get the MySQL product that owns the MongoDB product.
     */
    public function mysqlProduct()
    {
        return $this->belongsTo(\App\Models\Product::class, 'mysql_id');
    }
    
    /**
     * Get the number of reviews for the product.
     */
    public function getReviewsCountAttribute()
    {
        if (!array_key_exists('reviews_count', $this->attributes)) {
            $this->attributes['reviews_count'] = $this->reviews()->count();
        }
        return $this->attributes['reviews_count'];
    }
