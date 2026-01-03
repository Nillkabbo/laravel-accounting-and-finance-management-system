<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4 space-y-4">
        <h3 class="text-lg font-semibold text-gray-900">Income register</h3>
        <div class="grid gap-3 grid-cols-1 md:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">From</span>
                <input type="date" wire:model.debounce.500ms="from" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">To</span>
                <input type="date" wire:model.debounce.500ms="to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Category</span>
                <select wire:model="categoryId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Source</span>
                <select wire:model="sourceId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All</option>
                    @foreach($sources as $source)
                        <option value="{{ $source->id }}">{{ $source->name }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <div class="flex items-center justify-between text-sm text-gray-500">
            <div>Showing {{ $incomes->count() }} of {{ $incomes->total() }} entries</div>
            <label class="flex items-center space-x-2">
                <span>Per page</span>
                <select wire:model="perPage" class="rounded-md border-gray-300">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                </select>
            </label>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Source</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Captured by</th>
                    <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Notes</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($incomes as $income)
                    <tr>
                        <td class="px-3 py-2 text-sm text-gray-700">{{ $income->date->format('Y-m-d') }}</td>
                        <td class="px-3 py-2 text-sm font-semibold text-green-600">${{ number_format($income->amount, 2) }}</td>
                        <td class="px-3 py-2 text-sm text-gray-700">{{ $income->category->name ?? '—' }}</td>
                        <td class="px-3 py-2 text-sm text-gray-700">{{ $income->source->name ?? '—' }}</td>
                        <td class="px-3 py-2 text-sm text-gray-700">{{ $income->user->name ?? 'System' }}</td>
                        <td class="px-3 py-2 text-sm text-gray-500">{{ $income->notes }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500">
                            No income entries match the filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-end">
        {{ $incomes->links() }}
    </div>
</div>
