<?php

namespace App\Models\MongoDB;

use App\Models\OrderItem as MysqlOrderItem;
use Illuminate\Support\Facades\Log;

class OrderItem extends BaseModel
{
    protected $collection = 'order_items';
    
    protected $fillable = [
        'mysql_id',
        'order_id',
        'product_id',
        'name',
        'sku',
        'price',
        'quantity',
        'total',
        'options',
        'product',
        'order',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'price' => 'float',
        'quantity' => 'integer',
        'total' => 'float',
        'options' => 'array',
        'product' => 'array',
        'order' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public static function boot()
    {
        parent::boot();

        static::saved(function ($model) {
            // If this is a new document, sync it back to MySQL
            if (isset($model->mysql_id)) {
                try {
                    $mysqlOrderItem = MysqlOrderItem::find($model->mysql_id);
                    if ($mysqlOrderItem) {
                        $mysqlOrderItem->fill($model->toArray());
                        $mysqlOrderItem->save();
                    }
                } catch (\Exception $e) {
                    Log::error('Error syncing MongoDB OrderItem to MySQL: ' . $e->getMessage());
                }
            }
        });
    }

    public function mysqlOrderItem()
    {
        return $this->belongsTo(MysqlOrderItem::class, 'mysql_id');
    }

    public function getFormattedPriceAttribute()
    {
        return '₹' . number_format($this->price, 2);
    }

    public function getFormattedTotalAttribute()
    {
        return '₹' . number_format($this->total, 2);
    }
}
