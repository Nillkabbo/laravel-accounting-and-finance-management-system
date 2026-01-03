<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">General ledger activity</h3>
                <p class="text-sm text-gray-500">Browse transaction-level ledger entries per account and date range.</p>
            </div>
            <span class="text-xs text-gray-400">Livewire table</span>
        </div>
        <div class="mt-4 grid gap-3 grid-cols-1 sm:grid-cols-3 lg:grid-cols-6">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Account</span>
                <select wire:model="accountId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All accounts</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">{{ $account->code }} — {{ $account->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">From</span>
                <input type="date" wire:model="from" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">To</span>
                <input type="date" wire:model="to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Search account</span>
                <input type="search" wire:model.debounce.400ms="search" placeholder="Name or code" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Rows per page</span>
                <select wire:model="perPage" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="12">12</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </label>
        </div>
        @unless($ledgerExists)
            <div class="mt-3 text-sm text-yellow-700 bg-yellow-50 border border-yellow-200 rounded-md px-3 py-2">
                Ledger data isn't available yet. Run the migrations that create the `general_ledger` table.
            </div>
        @endunless
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Date</th>
                        <th class="px-4 py-3 text-left">Account</th>
                        <th class="px-4 py-3 text-left">Debit</th>
                        <th class="px-4 py-3 text-left">Credit</th>
                        <th class="px-4 py-3 text-left">Balance</th>
                        <th class="px-4 py-3 text-left">Reference</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($entries as $entry)
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-900">{{ $entry->date->format('Y-m-d') }}</p>
                                <p class="text-xs text-gray-400">{{ $entry->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm font-semibold text-gray-800">{{ $entry->chartOfAccount->code ?? '--' }} — {{ $entry->chartOfAccount->name ?? 'Unknown' }}</p>
                                <p class="text-xs text-gray-500">{{ $entry->chartOfAccount->accountType->name ?? 'Account type' }}</p>
                            </td>
                            <td class="px-4 py-3 text-green-600 font-semibold">
                                ${{ number_format($entry->debit, 2) }}
                            </td>
                            <td class="px-4 py-3 text-red-600 font-semibold">
                                ${{ number_format($entry->credit, 2) }}
                            </td>
                            <td class="px-4 py-3 font-semibold text-gray-900">
                                ${{ number_format($entry->balance, 2) }}
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">
                                {{ class_basename($entry->reference_type ?? '') }} #{{ $entry->reference_id ?? 'n/a' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No ledger entries match the filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $entries->links() }}
        </div>
    </div>
</div>
