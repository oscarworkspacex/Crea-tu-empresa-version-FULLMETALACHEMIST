<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    public static function setValue(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
    }

    public static function paymentsEnabled(): bool
    {
        return (bool) (int) static::getValue('payments_enabled', '0');
    }

    public static function paymentAmount(): float
    {
        return (float) static::getValue('payment_amount', '0');
    }

    public static function paymentLink(): string
    {
        return (string) static::getValue('payment_link', '');
    }

    public static function paymentDescription(): string
    {
        return (string) static::getValue('payment_description', 'Constitución de sociedad mercantil');
    }

    public static function paymentCurrency(): string
    {
        return (string) static::getValue('payment_currency', 'MXN');
    }
}
