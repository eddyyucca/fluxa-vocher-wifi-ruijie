<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'plan_key',
        'plan_name',
        'user_group',
        'period_label',
        'duration_days',
        'price',
        'status',
        'source_status',
        'disabled',
        'devices',
        'mac_binding',
        'traffic_info',
        'speed_limit',
        'source_created_at',
        'source_activated_at',
        'expired_at',
        'sold_at',
        'used_at',
        'customer_name',
        'customer_phone',
        'notes',
        'source_file',
    ];

    protected $casts = [
        'source_created_at' => 'datetime',
        'source_activated_at' => 'datetime',
        'expired_at' => 'datetime',
        'sold_at' => 'datetime',
        'used_at' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === 'expired'
            || ($this->expired_at !== null && $this->expired_at->isPast());
    }

    public function getDisplayStatusAttribute(): string
    {
        return match ($this->status) {
            'ready' => 'Ready',
            'sold' => 'Sudah Diberikan',
            'used' => 'Terpakai',
            'expired' => 'Expired',
            default => ucfirst($this->status),
        };
    }

    public function syncExpiredStatus(): void
    {
        if ($this->expired_at && $this->expired_at->isPast() && $this->status !== 'used') {
            $this->status = 'expired';
        }
    }
}
