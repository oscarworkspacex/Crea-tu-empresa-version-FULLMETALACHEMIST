<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class IntakeSubmission extends Model
{
    use HasFactory;

    public const TRACKING_STEPS = [
        1 => 'Captura de información',
        2 => 'Denominación autorizada',
        3 => 'En espera de proyecto',
        4 => 'Revisa tu proyecto',
        5 => 'Fecha para firma',
        6 => 'Entrega de copias certificadas',
        7 => 'Inscrito ante RPPyC',
        8 => 'Entrega de testimonio con boleta de inscripción ante el RPPyC',
    ];

    protected $fillable = [
        'user_id',
        'form_data',
        'payment_status',
        'review_status',
        'tracking_step',
        'reviewer_id',
        'admin_notes',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'form_data' => 'array',
            'submitted_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('review_status', 'pending');
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('payment_status', 'pending');
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function latestPayment()
    {
        return $this->morphOne(Payment::class, 'payable')->latestOfMany();
    }

    public function syncPaymentStatus(Payment $payment): void
    {
        if ($payment->status === 'approved' && $this->payment_status !== 'paid') {
            $this->update(['payment_status' => 'paid']);
        }
    }

    public function trackingLogs(): HasMany
    {
        return $this->hasMany(SubmissionTrackingLog::class)->orderBy('created_at');
    }

    public function getProjectName(): ?string
    {
        $name = $this->form_data['proyectoNombre'] ?? null;

        if (! is_string($name)) {
            return null;
        }

        $name = trim($name);

        return $name === '' ? null : $name;
    }

    public function getCompanyNames(): array
    {
        return array_values(array_filter([
            $this->form_data['nombre1'] ?? null,
            $this->form_data['nombre2'] ?? null,
            $this->form_data['nombre3'] ?? null,
        ]));
    }
}
