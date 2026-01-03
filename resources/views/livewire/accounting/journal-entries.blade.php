<div class="space-y-6">
    <div class="bg-white rounded-lg border border-gray-100 shadow-sm p-4 space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Journal entries</h3>
            <span class="text-sm text-gray-500">Balanced debits & credits</span>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-600">Description</label>
            <input type="text" wire:model.defer="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <p class="text-xs font-semibold text-gray-500">Entries</p>
            <div class="space-y-3 mt-2">
                @foreach($items as $index => $row)
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-2 items-end">
                        <div class="md:col-span-2">
                            <label class="block text-xs text-gray-500">Account</label>
                            <select wire:model="items.{{ $index }}.account_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Select account</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->code }} — {{ $account->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Debit</label>
                            <input type="number" step="0.01" wire:model.defer="items.{{ $index }}.debit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500">Credit</label>
                            <input type="number" step="0.01" wire:model.defer="items.{{ $index }}.credit" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="space-x-1">
                            <button type="button" wire:click="addRow" class="text-blue-600 text-sm">Add</button>
                            @if(count($items) > 2)
                                <button type="button" wire:click="removeRow({{ $index }})" class="text-red-600 text-sm">Remove</button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="text-right">
            <button wire:click="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md shadow">Save entry</button>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-100 shadow-sm p-4">
        <h4 class="text-lg font-semibold text-gray-900">Recent ledger activity</h4>
        <div class="mt-3 divide-y divide-gray-100">
            @forelse($ledger as $entry)
                <div class="py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ $entry->description }}</p>
                        <p class="text-xs text-gray-500">{{ $entry->created_at->format('Y-m-d H:i') }} · {{ $entry->items_count }} items</p>
                    </div>
                    <span class="text-xs text-gray-400">#{{ $entry->id }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-500">No journal entries yet.</p>
            @endforelse
        </div>
    </div>
</div>
