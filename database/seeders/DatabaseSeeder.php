<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'مدير النظام', 'password' => Hash::make('password')],
        );

        Setting::put(Setting::COMPANY_NAME, 'وكالة الإعلانات');
        Setting::put(Setting::EXCHANGE_RATE, (string) Setting::DEFAULT_RATE);

        $this->call(LedgerSeeder::class);
    }
}
