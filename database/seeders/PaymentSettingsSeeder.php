<?php

namespace Database\Seeders;

use App\Models\AppSetting;
use Illuminate\Database\Seeder;

class PaymentSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'payments_enabled' => '0',
            'payment_amount' => '8500',
            'payment_link' => '',
            'payment_description' => 'Constitución de sociedad mercantil',
            'payment_currency' => 'MXN',
        ];

        foreach ($defaults as $key => $value) {
            AppSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
