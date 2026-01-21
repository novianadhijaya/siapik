<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $income = [
            'Donasi Jamaah',
            'Kotak Amal',
            'Infaq Jumat',
        ];

        foreach ($income as $name) {
            Category::firstOrCreate(
                ['type' => 'income', 'name' => $name],
                ['is_public_visible' => true]
            );
        }

        $expense = [
            'Operasional',
            'Kebersihan',
            'Listrik & Air',
        ];

        foreach ($expense as $name) {
            Category::firstOrCreate(
                ['type' => 'expense', 'name' => $name],
                ['is_public_visible' => true]
            );
        }
    }
}
