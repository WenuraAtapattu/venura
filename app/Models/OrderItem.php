<?php

namespace App\Models;

use App\Models\MongoDB\OrderItem as MongoOrderItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'product_id',
        'name',
        'sku',
        'price',
        'quantity',
        'total',
        'options',
    ];

    protected $casts = [
        'price' => 'float',
        'quantity' => 'integer',
        'total' => 'float',
        'options' => 'array',
    ];

    protected static function booted()
    {
        static::created(function ($orderItem) {
            $orderItem->syncToMongoDB();
        });

        static::updated(function ($orderItem) {
            $orderItem->syncToMongoDB();
        });

        static::deleted(function ($orderItem) {
            MongoOrderItem::where('mysql_id', $orderItem->id)->delete();
        });
    }

    public function syncToMongoDB()
    {
        $mongoData = $this->toArray();
        $mongoData['mysql_id'] = $this->id;
        
        // Load relationships if not already loaded
        if (!$this->relationLoaded('product')) {
            $this->load('product');
        }
        if (!$this->relationLoaded('order')) {
            $this->load('order');
        }
        
        if ($this->relationLoaded('product')) {
            $mongoData['product'] = $this->product->toArray();
        }
        
        if ($this->relationLoaded('order')) {
            $mongoData['order'] = [
                'id' => $this->order->id,
                'order_number' => $this->order->order_number,
                'status' => $this->order->status,
                'total' => $this->order->total,
            ];
        }
        
        MongoOrderItem::updateOrCreate(
            ['mysql_id' => $this->id],
            $mongoData
        );
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function mongoOrderItem()
    {
        return $this->hasOne(MongoOrderItem::class, 'mysql_id');
    }

    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->price, 2);
    }

    public function getFormattedTotalAttribute()
    {
        return '₹' . number_format($this->total, 2);
    }

    public function calculateTotal()
    {
        $this->total = $this->price * $this->quantity;
        return $this->total;
    }
}
