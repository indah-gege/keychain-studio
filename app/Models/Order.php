<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'customer_name', 'customer_phone',
        'customer_address', 'notes', 'payment_method', 'payment_proof',
        'payment_status', 'order_status', 'total_price',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'KC-' . strtoupper(Str::random(8));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->order_status) {
            'pending'    => ['label' => 'Pending',     'class' => 'bg-yellow-100 text-yellow-700'],
            'processing' => ['label' => 'Diproses',    'class' => 'bg-blue-100 text-blue-700'],
            'completed'  => ['label' => 'Selesai',     'class' => 'bg-green-100 text-green-700'],
            'cancelled'  => ['label' => 'Dibatalkan',  'class' => 'bg-red-100 text-red-700'],
            default      => ['label' => 'Unknown',     'class' => 'bg-gray-100 text-gray-600'],
        };
    }

    public function getPaymentBadgeAttribute(): array
    {
        return match ($this->payment_status) {
            'verified' => ['label' => 'Terverifikasi', 'class' => 'bg-green-100 text-green-700'],
            'rejected' => ['label' => 'Ditolak',       'class' => 'bg-red-100 text-red-700'],
            default    => ['label' => 'Menunggu',      'class' => 'bg-yellow-100 text-yellow-700'],
        };
    }
}