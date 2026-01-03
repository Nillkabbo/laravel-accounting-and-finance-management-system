<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Expense filters</h3>
            <p class="text-sm text-gray-500">Filter by dates, category, department, and status.</p>
        </div>
        <div class="mt-4 grid gap-3 grid-cols-1 md:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">From</span>
                <input type="date" wire:model="from" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">To</span>
                <input type="date" wire:model="to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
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
                <span class="text-xs font-semibold text-gray-500">Department & Status</span>
                <div class="mt-1 grid grid-cols-2 gap-2">
                    <select wire:model="departmentId" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">All departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                    <select wire:model="status" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">Any status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="paid">Paid</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </label>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Amount</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Department</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Captured by</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Notes</th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
            @forelse($expenses as $expense)
                <tr>
                    <td class="px-3 py-2 text-sm text-gray-700">{{ $expense->date->format('Y-m-d') }}</td>
                    <td class="px-3 py-2 text-sm font-semibold text-red-600">${{ number_format($expense->amount, 2) }}</td>
                    <td class="px-3 py-2 text-sm text-gray-700">{{ $expense->category->name ?? '—' }}</td>
                    <td class="px-3 py-2 text-sm text-gray-700">{{ $expense->department->name ?? '—' }}</td>
                    <td class="px-3 py-2 text-sm">
                        <span class="px-2 py-1 text-xs rounded-full border {{ $expense->status === 'approved' ? 'border-green-200 text-green-700' : ($expense->status === 'paid' ? 'border-blue-200 text-blue-700' : 'border-gray-200 text-gray-600') }}">
                            {{ ucfirst($expense->status ?? 'pending') }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-sm text-gray-700">{{ $expense->user?->name ?? 'System' }}</td>
                    <td class="px-3 py-2 text-sm text-gray-500">{{ $expense->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-3 py-6 text-center text-sm text-gray-500">No expenses yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-end">
        {{ $expenses->links() }}
    </div>
</div>
