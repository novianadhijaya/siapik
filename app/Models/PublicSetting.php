<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_enabled',
        'show_balance_per_cash',
        'show_transaction_list',
        'show_income_categories',
        'show_expense_categories',
        'period_default',
    ];

    protected $casts = [
        'public_enabled' => 'boolean',
        'show_balance_per_cash' => 'boolean',
        'show_transaction_list' => 'boolean',
        'show_income_categories' => 'boolean',
        'show_expense_categories' => 'boolean',
    ];
}
