<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublicSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage public settings') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'public_enabled' => ['nullable', 'boolean'],
            'show_balance_per_cash' => ['nullable', 'boolean'],
            'show_transaction_list' => ['nullable', 'boolean'],
            'show_income_categories' => ['nullable', 'boolean'],
            'show_expense_categories' => ['nullable', 'boolean'],
            'period_default' => ['required', 'in:monthly,weekly'],
        ];
    }
}
