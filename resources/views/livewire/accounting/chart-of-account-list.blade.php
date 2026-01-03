<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4 flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Chart of accounts</h3>
            <p class="text-sm text-gray-500">Browse and filter ledger accounts by code or name.</p>
        </div>
        <div class="flex items-center space-x-2">
            <input type="text" wire:model.debounce.500ms="search" placeholder="Search code or name..."
                   class="rounded-md border-gray-300 focus:border-indigo-600 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
            <select wire:model="perPage" class="rounded-md border-gray-300">
                <option value="10">10 / page</option>
                <option value="25">25 / page</option>
                <option value="50">50 / page</option>
            </select>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 overflow-hidden">
        <div class="min-w-full divide-y divide-gray-100">
            @foreach($accounts as $account)
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 px-4 py-4 hover:bg-gray-50">
                    <div>
                        <p class="text-sm uppercase text-gray-500">Code</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $account->code }}</p>
                    </div>
                    <div>
                        <p class="text-sm uppercase text-gray-500">Name</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $account->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm uppercase text-gray-500">Type</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $account->accountType->name ?? '—' }}</p>
                        <p class="text-sm text-gray-500">{{ ucfirst($account->normal_balance) ?? 'debit' }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex justify-end">
        {{ $accounts->links() }}
    </div>
</div>
