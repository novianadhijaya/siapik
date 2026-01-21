<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create transactions') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'trx_date' => ['required', 'date'],
            'type' => ['required', 'in:income,expense'],
            'cash_account_id' => ['required', 'exists:cash_accounts,id'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('type', $this->input('type')),
            ],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'public_note' => ['nullable', 'string'],
            'internal_note' => ['nullable', 'string'],
            'status' => ['nullable', 'in:draft,pending'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'max:4096'],
        ];
    }
}
