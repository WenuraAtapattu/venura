<?php

namespace App\Models;

use App\Models\MongoDB\Payment as MongoPayment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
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
    ];

    protected $casts = [
        'amount' => 'float',
        'payment_details' => 'array',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::created(function ($payment) {
            $payment->syncToMongoDB();
        });

        static::updated(function ($payment) {
            $payment->syncToMongoDB();
        });

        static::deleted(function ($payment) {
            MongoPayment::where('mysql_id', $payment->id)->delete();
        });
    }

    public function syncToMongoDB()
    {
        $mongoData = $this->toArray();
        $mongoData['mysql_id'] = $this->id;
        
        // Load relationships if not already loaded
        if (!$this->relationLoaded('order')) {
            $this->load('order');
        }
        
        if ($this->relationLoaded('order')) {
            $mongoData['order'] = $this->order->toArray();
        }
        
        MongoPayment::updateOrCreate(
            ['mysql_id' => $this->id],
            $mongoData
        );
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function mongoPayment()
    {
        return $this->hasOne(MongoPayment::class, 'mysql_id');
    }

    public function getFormattedAmountAttribute()
    {
        return '₹' . number_format($this->amount, 2);
    }

    public function markAsPaid($transactionId = null)
    {
        $this->status = 'completed';
        $this->transaction_id = $transactionId ?? $this->transaction_id;
        $this->paid_at = now();
        return $this->save();
    }

    public function markAsFailed($reason = null)
    {
        $this->status = 'failed';
        $this->failure_reason = $reason;
        return $this->save();
    }

    public function markAsRefunded()
    {
        $this->status = 'refunded';
        $this->refunded_at = now();
        return $this->save();
    }

    public function isPaid()
    {
        return $this->status === 'completed' && $this->paid_at !== null;
    }

    public function isFailed()
    {
        return $this->status === 'failed';
    }

    public function isRefunded()
    {
        return $this->status === 'refunded' && $this->refunded_at !== null;
    }
}
