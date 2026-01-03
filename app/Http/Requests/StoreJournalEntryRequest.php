<?php

namespace App\Http\Requests;

use App\Models\JournalEntry;
use Illuminate\Validation\Rule;

class StoreJournalEntryRequest extends ApiRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', JournalEntry::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'entry_number' => ['sometimes', 'string', 'max:255', Rule::unique('journal_entries', 'entry_number')],
            'date' => ['required', 'date'],
            'description' => ['sometimes', 'string'],
            'items' => ['required', 'array', 'min:2'],
            'items.*.chart_of_account_id' => ['required', 'exists:chart_of_accounts,id'],
            'items.*.debit' => ['nullable', 'numeric', 'min:0'],
            'items.*.credit' => ['nullable', 'numeric', 'min:0'],
            'items.*.description' => ['sometimes', 'string'],
        ];
    }
}
