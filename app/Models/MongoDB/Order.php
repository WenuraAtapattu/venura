<?php

namespace App\Models\MongoDB;

use App\Models\Order as MysqlOrder;
use Illuminate\Support\Facades\Log;
use Jenssegers\Mongodb\Eloquent\Model;

class Order extends Model
{
    /**
     * Order status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REFUNDED = 'refunded';
    const STATUS_COMPLETED = 'completed';

    /**
     * The collection associated with the model.
     *
     * @var string
     */
    protected $collection = 'orders';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'mysql_id',
        'user_id',
        'order_number',
        'status',
        'total',
        'subtotal',
        'tax',
        'shipping_cost',
        'discount_amount',
        'shipping_address',
        'billing_address',
        'shipping_method',
        'payment_method',
        'payment_status',
        'payment_id',
        'currency',
        'tracking_number',
        'notes',
        'ip_address',
        'user_agent',
        'browser',
        'platform',
        'device',
        'items',
        'user',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'returned_at',
        'refunded_at',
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
        'total' => 'float',
        'subtotal' => 'float',
        'tax' => 'float',
        'shipping_cost' => 'float',
        'discount_amount' => 'float',
        'shipping_address' => 'array',
        'billing_address' => 'array',
        'items' => 'array',
        'user' => 'array',
        'grouped_products' => 'array',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'returned_at' => 'datetime',
        'refunded_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];


    /**
     * Get the MySQL order that owns this MongoDB order.
     *
     * @return \Jenssegers\Mongodb\Relations\BelongsTo
     */
    public function mysqlOrder()
    {
        return $this->belongsTo(MysqlOrder::class, 'mysql_id');
    }

    /**
     * Get the order's items.
     *
     * @return \Jenssegers\Mongodb\Relations\HasMany
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'mysql_id');
    }

    /**
     * Get the order's user.
     *
     * @return \Jenssegers\Mongodb\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Sync the order with its MySQL counterpart.
     *
     * @param  \App\Models\Order  $mysqlOrder
     * @return bool
     */
    public function syncWithMysql(MysqlOrder $mysqlOrder)
    {
        try {
            $this->fill($mysqlOrder->toArray());
            $this->mysql_id = $mysqlOrder->id;
            
            // Load relationships if not already loaded
            if (!$mysqlOrder->relationLoaded('items')) {
                $mysqlOrder->load('items');
            }
            
            if (!$mysqlOrder->relationLoaded('user')) {
                $mysqlOrder->load('user');
            }
            
            $this->items = $mysqlOrder->items->map(function ($item) {
                return array_merge($item->toArray(), [
                    'product' => $item->product ? $item->product->toArray() : null,
                    'variation' => $item->variation ? $item->variation->toArray() : null
                ]);
            })->toArray();
            
            $this->user = $mysqlOrder->user ? $mysqlOrder->user->toArray() : null;
            
            return $this->save();
        } catch (\Exception $e) {
            Log::error('Failed to sync order with MySQL: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get the order status as a human-readable string.
     *
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }

    /**
     * Check if the order is paid.
     *
     * @return bool
     */
    public function getIsPaidAttribute()
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Get the formatted total amount.
     *
     * @return string
     */
    public function getFormattedTotalAttribute()
    {
        $currency = $this->currency ?? config('app.currency', 'USD');
        return number_format($this->total, 2) . ' ' . $currency;
    }

    /**
     * Get the order items total quantity.
     *
     * @return int
     */
    public function getTotalQuantityAttribute()
    {
        return collect($this->items)->sum('quantity');
    }

    /**
     * Scope a query to only include orders with a given status.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @param  string  $status
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include paid orders.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    /**
     * Scope a query to only include orders for a specific user.
     *
     * @param  \Jenssegers\Mongodb\Query\Builder  $query
     * @param  int  $userId
     * @return \Jenssegers\Mongodb\Query\Builder
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Get the order's shipping address as an object.
     *
     * @return object
     */
    public function getShippingAddressAttribute($value)
    {
        return is_string($value) ? json_decode($value, false) : (object) $value;
    }

    /**
     * Get the order's billing address as an object.
     *
     * @return object
     */
    public function getBillingAddressAttribute($value)
    {
        return is_string($value) ? json_decode($value, false) : (object) $value;
    }

    /**
     * Get the order's payment method name.
     *
     * @return string
     */
    public function getPaymentMethodNameAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->payment_method));
    }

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
                    $mysqlOrder = MysqlOrder::find($model->mysql_id);
                    if ($mysqlOrder) {
                        $mysqlOrder->fill($model->toArray());
                        $mysqlOrder->save();
                    }
                } catch (\Exception $e) {
                    Log::error('Error syncing MongoDB Order to MySQL: ' . $e->getMessage());
                }
            }
        });
    }

    public function mysqlOrder()
    {
        return $this->belongsTo(MysqlOrder::class, 'mysql_id');
    }
}
