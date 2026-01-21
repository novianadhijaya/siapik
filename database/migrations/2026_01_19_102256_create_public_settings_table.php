<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('public_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('public_enabled')->default(false);
            $table->boolean('show_balance_per_cash')->default(false);
            $table->boolean('show_transaction_list')->default(false);
            $table->boolean('show_income_categories')->default(true);
            $table->boolean('show_expense_categories')->default(true);
            $table->enum('period_default', ['monthly', 'weekly'])->default('monthly');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_settings');
    }
};
