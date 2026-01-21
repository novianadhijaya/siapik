<?php

namespace Database\Seeders;

use App\Models\CashAccount;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have a user
        $user = User::first();
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Admin System',
                'email' => 'admin@example.com',
            ]);
        }

        // 1. Create/Update Cash Accounts
        $musholaCash = CashAccount::firstOrCreate(['name' => 'Kas Mushola'], ['type' => 'cash']);
        $musholaCash->update(['opening_balance' => 25000000, 'is_active' => true]);

        $rukemCash = CashAccount::firstOrCreate(['name' => 'Kas Rukem'], ['type' => 'cash']);
        $rukemCash->update(['opening_balance' => 30000000, 'is_active' => true]);

        // 2. Create Categories
        $categories = [
            // Mushola Income
            ['name' => 'Infaq Jumat', 'type' => 'income', 'group' => 'mushola'],
            ['name' => 'Kotak Amal', 'type' => 'income', 'group' => 'mushola'],
            ['name' => 'Donasi Pembangunan', 'type' => 'income', 'group' => 'mushola'],
            // Mushola Expense
            ['name' => 'Listrik', 'type' => 'expense', 'group' => 'mushola'],
            ['name' => 'Air', 'type' => 'expense', 'group' => 'mushola'],
            ['name' => 'Honor Marbot', 'type' => 'expense', 'group' => 'mushola'],
            ['name' => 'Perbaikan', 'type' => 'expense', 'group' => 'mushola'],
            // Rukem Income
            ['name' => 'Iuran Bulanan', 'type' => 'income', 'group' => 'rukem'],
            ['name' => 'Sumbangan Duka', 'type' => 'income', 'group' => 'rukem'],
            // Rukem Expense
            ['name' => 'Santunan Kematian', 'type' => 'expense', 'group' => 'rukem'],
            ['name' => 'Pembelian Kain Kafan', 'type' => 'expense', 'group' => 'rukem'],
            ['name' => 'Operasional Ambulans', 'type' => 'expense', 'group' => 'rukem'],
        ];

        foreach ($categories as $catData) {
            Category::firstOrCreate(
                ['name' => $catData['name'], 'type' => $catData['type'], 'group' => $catData['group']],
                ['is_public_visible' => true]
            );
        }

        // Reload categories to get IDs
        $cats = Category::all();

        // 3. Clear Old Dummy Transactions
        Transaction::whereIn('cash_account_id', [$musholaCash->id, $rukemCash->id])->delete();

        // 4. Generate Transactions
        DB::transaction(function () use ($user, $musholaCash, $rukemCash, $cats) {
            // Mushola: Last Year
            $this->generateTransactions($user, $musholaCash, $cats->where('group', 'mushola'), 50, Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear());
            // Mushola: Jan Current Year
            $this->generateTransactions($user, $musholaCash, $cats->where('group', 'mushola'), 20, Carbon::now()->startOfYear(), Carbon::createFromDate(null, 1, 31));

            // Rukem: Last Year
            $this->generateTransactions($user, $rukemCash, $cats->where('group', 'rukem'), 50, Carbon::now()->subYear()->startOfYear(), Carbon::now()->subYear()->endOfYear());
            // Rukem: Jan Current Year
            $this->generateTransactions($user, $rukemCash, $cats->where('group', 'rukem'), 20, Carbon::now()->startOfYear(), Carbon::createFromDate(null, 1, 31));
        });
    }

    private function generateTransactions($user, $cashAccount, $categories, $count, $startDate, $endDate)
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 0; $i < $count; $i++) {
            $category = $categories->random();

            // Random date within specified range
            $date = Carbon::createFromTimestamp(rand($startDate->timestamp, $endDate->timestamp));

            // WEIGHTED AMOUNTS TO ENSURE POSITIVE BALANCE
            $amount = match ($category->type) {
                'income' => rand(1000000, 8000000), // 1m - 8m (Higher Income)
                'expense' => rand(50000, 500000),   // 50k - 500k (Lower Expense)
            };

            // Round to nearest thousands
            $amount = round($amount, -3);

            Transaction::create([
                'trx_no' => 'TRX-' . strtoupper($faker->bothify('??####')),
                'trx_date' => $date,
                'type' => $category->type,
                'cash_account_id' => $cashAccount->id,
                'category_id' => $category->id,
                'amount' => $amount,
                'public_note' => $faker->sentence(),
                'internal_note' => $faker->sentence(),
                'status' => 'approved',
                'created_by' => $user->id,
                'approved_by' => $user->id,
                'approved_at' => $date,
            ]);
        }
    }
}
