<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Budgets</h3>
                <p class="text-sm text-gray-500">Filter by department, period, and status to spot overspending.</p>
            </div>
        </div>
        <div class="mt-4 grid gap-3 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Search</span>
                <input type="search" wire:model.debounce.400ms="search" placeholder="Budget name or code" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Department</span>
                <select wire:model="departmentId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Month</span>
                <input type="number" min="1" max="12" wire:model="periodMonth" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Year</span>
                <input type="number" min="2000" max="2100" wire:model="periodYear" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Status</span>
                <select wire:model="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Any</option>
                    <option value="planned">Planned</option>
                    <option value="approved">Approved</option>
                    <option value="locked">Locked</option>
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Results per page</span>
                <select wire:model="perPage" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="25">25</option>
                </select>
            </label>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white shadow-sm rounded-lg border border-gray-100">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-200">
                    <div>
                        <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Open budgets</h4>
                        <p class="text-xs text-gray-500">{{ $budgets->total() }} budgets</p>
                    </div>
                    <div class="text-xs text-gray-500">Showing {{ $budgets->count() }} of {{ $budgets->total() }}</div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Budget</th>
                                <th class="px-4 py-3 text-left">Period</th>
                                <th class="px-4 py-3 text-left">Department</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-right">Budgeted</th>
                                <th class="px-4 py-3 text-right">Actual</th>
                                <th class="px-4 py-3 text-right">Variance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budgets as $budget)
                                @php
                                    $comparison = $comparisons[$budget->id] ?? null;
                                    $summary = $comparison['budget'] ?? [];
                                    $variance = $summary['variance'] ?? 0;
                                    $items = $comparison['items'] ?? [];
                                @endphp
                                <tr class="border-b border-gray-100">
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-gray-900">{{ $budget->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $budget->notes ?? 'No description' }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $budget->period_month ? str_pad($budget->period_month, 2, '0', STR_PAD_LEFT) : '--' }}/{{ $budget->period_year ?? '--' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $budget->department->name ?? 'General' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full {{ $budget->status === 'approved' ? 'bg-green-50 text-green-600' : ($budget->status === 'planned' ? 'bg-blue-50 text-blue-600' : 'bg-gray-50 text-gray-600') }}">
                                            {{ ucfirst($budget->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-900">
                                        ${{ number_format($summary['total_budgeted'] ?? $budget->total_amount ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-gray-600">
                                        ${{ number_format($summary['total_actual'] ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold {{ $variance > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                        ${{ number_format((float) $variance, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="7" class="px-4 py-3 bg-gray-50">
                                        <div class="grid gap-2 sm:grid-cols-2">
                                            @forelse($items as $item)
                                                <div class="rounded-lg border border-gray-200 p-2 text-xs">
                                                    <p class="font-semibold text-gray-800">{{ $item['chart_of_account']['name'] ?? 'Account' }}</p>
                                                    <p class="text-gray-500">Allocated: ${{ number_format($item['allocated_amount'] ?? 0, 2) }}</p>
                                                    <p class="text-gray-500">Actual: ${{ number_format($item['actual_amount'] ?? 0, 2) }}</p>
                                                    <p class="{{ ($item['variance'] ?? 0) > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                                                        Variance: ${{ number_format($item['variance'] ?? 0, 2) }}
                                                    </p>
                                                </div>
                                            @empty
                                                <p class="text-xs text-gray-400">Items not recorded yet.</p>
                                            @endforelse
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                        No budgets matching the filters.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t border-gray-100">
                    {{ $budgets->links() }}
                </div>
            </div>
        </div>
        <div class="space-y-4">
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Alerts board</h4>
                <p class="text-xs text-gray-500 mt-1">Recent overspending alerts generated by the comparison service.</p>
                <div class="mt-3 space-y-3 text-sm text-gray-700">
                    @forelse($alerts as $alert)
                        <div class="rounded-lg border border-gray-200 p-3">
                            <div class="flex items-center justify-between">
                                <p class="font-semibold text-gray-900">{{ $alert->budget->name ?? 'Budget' }}</p>
                                <span class="text-xs font-semibold {{ $alert->status === 'open' ? 'text-red-600' : 'text-emerald-600' }}">
                                    {{ ucfirst($alert->status) }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500">
                                {{ $alert->budgetItem->chartOfAccount->name ?? 'Account' }}
                            </p>
                            <p class="text-sm font-semibold text-gray-900">
                                Variance: ${{ number_format($alert->variance, 2) }}
                            </p>
                            <p class="text-xs text-gray-500">Actual: ${{ number_format($alert->actual_amount, 2) }} · Budgeted: ${{ number_format($alert->budgeted_amount, 2) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">No recent alerts.</p>
                    @endforelse
                </div>
            </div>
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Guidance</h4>
                <p class="text-xs text-gray-500">Use the budget comparison data to adjust allocations and resolve `open` alerts.</p>
                <p class="text-xs text-gray-500">Change the filters to focus on specific periods or departments.</p>
            </div>
        </div>
    </div>
</div>
