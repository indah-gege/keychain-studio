<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomOrder extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'material', 'color', 'shape',
        'accessory', 'description', 'reference_image',
        'estimated_price', 'admin_notes', 'status',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($o) {
            $o->order_number = 'KCC-' . strtoupper(Str::random(8));
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            'pending'   => ['label' => 'Menunggu Review', 'class' => 'bg-yellow-100 text-yellow-700'],
            'reviewed'  => ['label' => 'Sedang Direview', 'class' => 'bg-blue-100 text-blue-700'],
            'accepted',
            'approved'  => ['label' => 'Disetujui',       'class' => 'bg-green-100 text-green-700'],
            'completed' => ['label' => 'Selesai',         'class' => 'bg-green-100 text-green-700'],
            'rejected'  => ['label' => 'Ditolak',         'class' => 'bg-red-100 text-red-700'],
            default     => ['label' => 'Unknown',         'class' => 'bg-gray-100 text-gray-600'],
        };
    }
}