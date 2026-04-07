<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    protected $fillable = [
        'payable_type',
        'payable_id',
        'user_id',
        'mp_preference_id',
        'mp_payment_id',
        'amount',
        'currency',
        'status',
        'description',
        'external_reference',
        'mp_status',
        'mp_status_detail',
        'mp_response',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'mp_response' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('status', 'rejected');
    }

    public function markAsApproved(string $mpPaymentId, ?array $mpResponse = null): void
    {
        $this->update([
            'status' => 'approved',
            'mp_payment_id' => $mpPaymentId,
            'mp_status' => $mpResponse['status'] ?? 'approved',
            'mp_status_detail' => $mpResponse['status_detail'] ?? null,
            'mp_response' => $mpResponse,
            'paid_at' => now(),
        ]);

        $this->syncPayableStatus();
    }

    public function markAsRejected(string $mpPaymentId, ?array $mpResponse = null): void
    {
        $this->update([
            'status' => 'rejected',
            'mp_payment_id' => $mpPaymentId,
            'mp_status' => $mpResponse['status'] ?? 'rejected',
            'mp_status_detail' => $mpResponse['status_detail'] ?? null,
            'mp_response' => $mpResponse,
        ]);
    }

    public function markAsPending(string $mpPaymentId, ?array $mpResponse = null): void
    {
        $this->update([
            'mp_payment_id' => $mpPaymentId,
            'mp_status' => $mpResponse['status'] ?? 'pending',
            'mp_status_detail' => $mpResponse['status_detail'] ?? null,
            'mp_response' => $mpResponse,
        ]);
    }

    public function syncPayableStatus(): void
    {
        $payable = $this->payable;

        if ($payable && method_exists($payable, 'syncPaymentStatus')) {
            $payable->syncPaymentStatus($this);
        }
    }

    public static function generateExternalReference(): string
    {
        return 'PAY-' . Str::upper(Str::random(20));
    }
}
