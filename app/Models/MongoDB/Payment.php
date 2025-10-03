<?php

namespace App\Models\MongoDB;

use App\Models\Payment as MysqlPayment;
use Illuminate\Support\Facades\Log;

class Payment extends BaseModel
{
    protected $collection = 'payments';
    
    protected $fillable = [
        'mysql_id',
        'order_id',
        'transaction_id',
        'payment_method',
        'amount',
        'status',
        'currency',
        'payment_details',
        'paid_at',
        'refunded_at',
        'failure_reason',
        'order',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'amount' => 'float',
        'payment_details' => 'array',
        'order' => 'array',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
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
                    $mysqlPayment = MysqlPayment::find($model->mysql_id);
                    if ($mysqlPayment) {
                        $mysqlPayment->fill($model->toArray());
                        $mysqlPayment->save();
                    }
                } catch (\Exception $e) {
                    Log::error('Error syncing MongoDB Payment to MySQL: ' . $e->getMessage());
                }
            }
        });
    }

    public function mysqlPayment()
    {
        return $this->belongsTo(MysqlPayment::class, 'mysql_id');
    }

    public function getFormattedAmountAttribute()
    {
        return '₹' . number_format($this->amount, 2);
    }
}
