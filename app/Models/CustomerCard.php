<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CustomerCard extends Model
{
    protected $fillable = [
        'user_id',
        'card_number',
        'qr_token',
        'customer_name',
        'email',
        'phone',
        'status',
        'discount_percent',
        'issued_at',
        'expires_at',
        'notes',
    ];

    protected $casts = [
        'discount_percent' => 'decimal:2',
        'issued_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $card) {
            if (empty($card->card_number)) {
                do {
                    $number = 'IKM-' . now()->format('y') . '-' . strtoupper(Str::random(6));
                } while (self::where('card_number', $number)->exists());
                $card->card_number = $number;
            }

            if (empty($card->qr_token)) {
                do {
                    $token = Str::random(40);
                } while (self::where('qr_token', $token)->exists());
                $card->qr_token = $token;
            }

            if (empty($card->issued_at)) {
                $card->issued_at = now();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPublicUrlAttribute(): string
    {
        return route('customer-card.show', $this->qr_token);
    }

    public function getQrImageUrlAttribute(): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=0&data=' . urlencode($this->public_url);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active' && (is_null($this->expires_at) || $this->expires_at->isFuture());
    }
}
