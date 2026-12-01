<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    // status & payment_status tidak ada di $fillable: hanya diubah eksplisit oleh kode/admin.
    protected $fillable = [
        'code', 'user_id', 'customer_name', 'customer_phone', 'shipping_address',
        'delivery_method', 'payment_method', 'subtotal', 'shipping_cost', 'total',
        'notes', 'design_file',
    ];

    public const STATUSES = [
        'pending' => ['label' => 'Menunggu Konfirmasi', 'class' => 'badge-warning'],
        'confirmed' => ['label' => 'Dikonfirmasi', 'class' => 'badge-info'],
        'production' => ['label' => 'Sedang Diproduksi', 'class' => 'badge-primary'],
        'ready' => ['label' => 'Siap Diambil / Dikirim', 'class' => 'badge-success'],
        'completed' => ['label' => 'Selesai', 'class' => 'badge-dark'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'badge-danger'],
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => ['label' => 'Belum Dibayar', 'class' => 'badge-danger'],
        'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'class' => 'badge-warning'],
        'paid' => ['label' => 'Lunas', 'class' => 'badge-success'],
    ];

    public const DELIVERY_METHODS = [
        'pickup' => 'Ambil di toko',
        'delivery' => 'Dikirim ke alamat',
    ];

    public const PAYMENT_METHODS = [
        'transfer' => 'Transfer bank',
        'store' => 'Bayar di toko',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return self::STATUSES[$this->status]['class'] ?? 'badge-dark';
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status]['label'] ?? $this->payment_status;
    }

    public function getPaymentClassAttribute(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status]['class'] ?? 'badge-dark';
    }

    public function getDeliveryLabelAttribute(): string
    {
        return self::DELIVERY_METHODS[$this->delivery_method] ?? $this->delivery_method;
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->status === 'pending';
    }

    public static function generateCode(): string
    {
        do {
            $code = 'INV-'.now()->format('ymd').'-'.Str::upper(Str::random(5));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }
}
