<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'fulfillment_method',
        'location_block',
        'location_room',
        'total',
        'payment_method',
        'payment_status',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'awaiting_confirmation' => 'Menunggu konfirmasi',
            'accepted' => 'Diterima',
            'preparing' => 'Sedang disiapkan',
            'ready_for_delivery' => 'Siap diantar',
            'delivering' => 'Sedang diantar',
            'ready_for_pickup' => 'Siap diambil',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
            default => $this->status,
        };
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'cash' => 'Tunai',
            'qris' => 'QRIS',
            default => $this->payment_method,
        };
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'unpaid' => 'Belum dibayar',
            'awaiting_verification' => 'Menunggu verifikasi',
            'paid' => 'Sudah dibayar',
            default => $this->payment_status,
        };
    }

    public function isActive(): bool
    {
        return ! in_array($this->status, ['completed', 'rejected']);
    }

    public static function generateOrderNumber(): string
    {
        return 'KGO-'.strtoupper(substr(uniqid(), -6));
    }
}
