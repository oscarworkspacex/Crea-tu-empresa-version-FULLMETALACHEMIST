<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntakeSubmission extends Model
{
    use HasFactory;

    public const TRACKING_STEPS = [
        1 => 'Denominación autorizada',
        2 => 'Revisa tu proyecto',
        3 => 'Agenda fecha de firma',
        4 => 'Inscrito en RFC UEFM',
        5 => 'Estatutos inscritos y entregados al cliente',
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

    public function scopePending($query)
    {
        return $query->where('review_status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeUnpaid($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function trackingLogs(): HasMany
    {
        return $this->hasMany(SubmissionTrackingLog::class)->orderBy('created_at');
    }
}
