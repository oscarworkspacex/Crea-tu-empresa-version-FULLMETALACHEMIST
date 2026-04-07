<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notary extends Model
{
    use HasFactory;

    public const TYPE_NOTARY = 'notary';

    public const TYPE_INTERNAL = 'internal';

    protected $fillable = [
        'name',
        'email',
        'type',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeNotaries(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_NOTARY);
    }

    public function scopeInternal(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_INTERNAL);
    }
}
