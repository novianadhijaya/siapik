<?php

namespace Database\Seeders;

use App\Models\PublicSetting;
use Illuminate\Database\Seeder;

class PublicSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PublicSetting::firstOrCreate(
            ['id' => 1],
            [
                'public_enabled' => false,
                'show_balance_per_cash' => false,
                'show_transaction_list' => false,
                'show_income_categories' => true,
                'show_expense_categories' => true,
                'period_default' => 'monthly',
            ]
        );
    }
}
