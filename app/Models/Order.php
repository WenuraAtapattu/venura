<?php

namespace App\Models;

use App\Models\MongoDB\Order as MongoOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use SoftDeletes;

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
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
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
        'notes',
        'tracking_number',
        'shipped_at',
        'delivered_at',
        'cancelled_at',
        'returned_at',
        'refunded_at',
        'ip_address',
        'user_agent',
        'browser',
        'platform',
        'device',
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
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'returned_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = static::generateOrderNumber();
            }
            
            if (empty($order->status)) {
                $order->status = static::STATUS_PENDING;
            }
            
            // Set default currency if not provided
            if (empty($order->currency)) {
                $order->currency = config('app.currency', 'USD');
            }
        });
        
        static::created(function ($order) {
            $order->syncToMongoDB();
        });
        
        static::updated(function ($order) {
            $order->syncToMongoDB();
        });
        
        static::deleted(function ($order) {
            $order->deleteFromMongoDB();
        });
    }
    
    /**
     * Generate a unique order number.
     *
     * @return string
     */
    public static function generateOrderNumber()
    {
        $prefix = 'ORD-' . date('Ymd') . '-';
        $lastOrder = static::where('order_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();
            
        $number = $lastOrder 
            ? intval(str_replace($prefix, '', $lastOrder->order_number)) + 1 
            : 1;
            
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
    
    /**
     * Sync the order to MongoDB.
     *
     * @return bool
     */
    public function syncToMongoDB()
    {
        try {
            $mongoOrder = MongoOrder::where('mysql_id', $this->id)->first() ?: new MongoOrder();
            
            // Convert attributes to array and remove MongoDB specific fields
            $attributes = $this->toArray();
            unset($attributes['_id'], $attributes['id']);
            
            // Set the MySQL ID for reference
            $attributes['mysql_id'] = $this->id;
            
            // Save the MongoDB document
            $mongoOrder->fill($attributes);
            return $mongoOrder->save();
        } catch (\Exception $e) {
            \Log::error('Failed to sync order to MongoDB: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Delete the order from MongoDB.
     *
     * @return bool
     */
    public function deleteFromMongoDB()
    {
        try {
            return MongoOrder::where('mysql_id', $this->id)->delete();
        } catch (\Exception $e) {
            \Log::error('Failed to delete order from MongoDB: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the items for the order.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    /**
     * Get the shipping address as an object.
     *
     * @return object
     */
    public function getShippingAddressAttribute($value)
    {
        return is_string($value) ? json_decode($value) : $value;
    }
    
    /**
     * Get the billing address as an object.
     *
     * @return object
     */
    public function getBillingAddressAttribute($value)
    {
        return is_string($value) ? json_decode($value) : $value;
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
    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }
    
    /**
     * Check if the order is completed.
     *
     * @return bool
     */
    public function isCompleted()
    {
        return $this->status === static::STATUS_COMPLETED;
    }
    
    /**
     * Check if the order is cancelled.
     *
     * @return bool
     */
    public function isCancelled()
    {
        return $this->status === static::STATUS_CANCELLED;
    }
    
    /**
     * Mark the order as paid.
     *
     * @param  string  $paymentId
     * @return bool
     */
    public function markAsPaid($paymentId = null)
    {
        $this->payment_status = 'paid';
        $this->payment_id = $paymentId ?: $this->payment_id;
        return $this->save();
    }
    
    /**
     * Mark the order as shipped.
     *
     * @param  string  $trackingNumber
     * @return bool
     */
    public function markAsShipped($trackingNumber = null)
    {
        $this->status = static::STATUS_SHIPPED;
        $this->shipped_at = now();
        $this->tracking_number = $trackingNumber ?: $this->tracking_number;
        return $this->save();
    }
    
    /**
     * Mark the order as delivered.
     *
     * @return bool
     */
    public function markAsDelivered()
    {
        $this->status = static::STATUS_DELIVERED;
        $this->delivered_at = now();
        return $this->save();
    }
    
    /**
     * Cancel the order.
     *
     * @param  string  $reason
     * @return bool
     */
    public function cancel($reason = null)
    {
        $this->status = static::STATUS_CANCELLED;
        $this->cancelled_at = now();
        
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . "\n" : '') . "Cancellation reason: " . $reason;
        }
        
        return $this->save();
    }
    
    /**
     * Refund the order.
     *
     * @param  float  $amount
     * @param  string  $reason
     * @return bool
     */
    public function refund($amount = null, $reason = null)
    {
        $this->status = static::STATUS_REFUNDED;
        $this->refunded_at = now();
        
        if ($reason) {
            $this->notes = ($this->notes ? $this->notes . "\n" : '') . "Refund reason: " . $reason;
        }
        
        // Process refund logic here (e.g., call payment gateway)
        
        return $this->save();
    }
    
    
    /**
     * Get the order items total quantity.
     *
     * @return int
     */
    public function getTotalQuantityAttribute()
    {
        return $this->items->sum('quantity');
    }
    
    /**
     * Get the order's payment method name.
     *
     * @return string
     */
    public function getPaymentMethodNameAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->payment_method));
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function mongoOrder()
    {
        return $this->hasOne(MongoOrder::class, 'mysql_id');
    }

    /**
     * Get the formatted total amount with currency symbol.
     *
     * @return string
     */
    public function getFormattedTotalAttribute()
    {
        return '₹' . number_format($this->total, 2);
    }

    /**
     * Scope a query to only include pending orders.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include processing orders.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeShipped($query)
    {
        return $query->where('status', 'shipped');
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    public function scopeRecent($query, $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }
}
