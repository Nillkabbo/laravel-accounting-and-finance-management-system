<?php

namespace App\Http\Requests;

use App\Models\Expense;

class StoreExpenseAttachmentRequest extends ApiRequest
{
    public function authorize(): bool
    {
        $expense = $this->route('expense');

        return $expense && $this->user()?->can('attach', $expense) ?? false;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'max:5120'],
        ];
    }
}
