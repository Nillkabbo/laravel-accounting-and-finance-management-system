<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Reporting hub</h3>
                <p class="text-sm text-gray-500">Blend payroll, budget, and financial-statement insights in one place.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('reports.income') }}" class="px-3 py-2 text-sm rounded-md border border-indigo-200 text-indigo-700 hover:bg-indigo-50">Income report</a>
                <a href="{{ route('reports.expense') }}" class="px-3 py-2 text-sm rounded-md border border-red-200 text-red-700 hover:bg-red-50">Expense report</a>
            </div>
        </div>
        <div class="mt-4 grid gap-3 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">From</span>
                <input type="date" wire:model="from" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">To</span>
                <input type="date" wire:model="to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Payroll month</span>
                <input type="number" wire:model="periodMonth" min="1" max="12" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Payroll year</span>
                <input type="number" wire:model="periodYear" min="2000" max="2100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Payroll status</span>
                <select wire:model="payrollStatus" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Any</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="paid">Paid</option>
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Budget month</span>
                <input type="number" wire:model="budgetMonth" min="1" max="12" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Budget year</span>
                <input type="number" wire:model="budgetYear" min="2000" max="2100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Budget status</span>
                <select wire:model="budgetStatus" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Any</option>
                    <option value="planned">Planned</option>
                    <option value="approved">Approved</option>
                    <option value="locked">Locked</option>
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Statements as of</span>
                <input type="date" wire:model="statementsAsOf" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Payroll snapshot</h4>
                    <span class="text-xs text-gray-400">Filtered view</span>
                </div>
                <div class="mt-4 space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Monthly net</p>
                        <ul class="mt-2 space-y-2 text-sm text-gray-700">
                            @forelse($payroll['monthly'] as $row)
                                <li class="flex justify-between">
                                    <span>{{ $row['period'] }}</span>
                                    <span class="font-semibold text-indigo-600">${{ number_format($row['total_net'], 2) }}</span>
                                </li>
                            @empty
                                <li class="text-gray-400">No payroll data yet</li>
                            @endforelse
                        </ul>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Status / headcount</p>
                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            @forelse($payroll['by_status'] as $row)
                                <div class="rounded-lg border border-gray-200 p-2 text-xs">
                                    <p class="text-gray-400">{{ ucfirst($row['status']) }}</p>
                                    <p class="text-sm font-semibold text-gray-900">${{ number_format($row['total'], 2) }}</p>
                                    <p class="text-gray-500">{{ $row['count'] }} records</p>
                                </div>
                            @empty
                                <p class="text-gray-400 text-sm">No payroll summaries</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Budget variances</h4>
                    <span class="text-xs text-gray-400">{{ count($budgets) }} budgets</span>
                </div>
                <div class="mt-3 space-y-3">
                    @if(count($budgets) === 0)
                        <p class="text-gray-400 text-sm">No budgets available for the current filter.</p>
                    @else
                        @foreach(array_slice($budgets, 0, 3) as $comparison)
                            @php
                                $budget = $comparison['budget'] ?? [];
                                $variance = $budget['variance'] ?? 0;
                            @endphp
                            <div class="rounded-lg border border-gray-200 p-3">
                                <div class="flex justify-between">
                                    <p class="font-semibold text-gray-800">{{ $budget['name'] ?? 'Unnamed' }}</p>
                                    <span class="text-xs {{ $variance > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $variance > 0 ? 'Over' : 'Under' }} ${{ number_format(abs((float) $variance), 2) }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500">
                                    {{ $budget['department']['name'] ?? 'General' }} · {{ $budget['period_month'] ?? '??' }}/{{ $budget['period_year'] ?? '??' }}
                                </p>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Financial statements</h4>
                    <span class="text-xs text-gray-400">P&L & balance</span>
                </div>
                <div class="mt-4 space-y-3 text-sm text-gray-700">
                    <div>
                        <p class="text-xs text-gray-500">Profit & Loss</p>
                        <p class="font-semibold text-gray-900">Revenue: ${{ number_format($statements['profit_loss']['revenue'] ?? 0, 2) }}</p>
                        <p class="font-semibold text-red-600">Expenses: ${{ number_format($statements['profit_loss']['expenses'] ?? 0, 2) }}</p>
                        <p class="text-sm {{ ($statements['profit_loss']['net_income'] ?? 0) < 0 ? 'text-red-600' : 'text-green-600' }}">
                            Net {{ ($statements['profit_loss']['net_income'] ?? 0) < 0 ? 'loss' : 'income' }}:
                            ${{ number_format($statements['profit_loss']['net_income'] ?? 0, 2) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Balance sheet as of {{ $statements['balance_sheet']['as_of'] ?? now()->toDateString() }}</p>
                        <p class="text-sm text-gray-700">Assets: ${{ number_format($statements['balance_sheet']['assets'] ?? 0, 2) }}</p>
                        <p class="text-sm text-gray-700">Liabilities: ${{ number_format($statements['balance_sheet']['liabilities'] ?? 0, 2) }}</p>
                        <p class="text-sm text-gray-700">Equity: ${{ number_format($statements['balance_sheet']['equity'] ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Quick status</h4>
                <div class="mt-3 space-y-2 text-sm text-gray-700">
                    <p class="text-gray-500">Refresh the hub whenever filters change; data updates instantly.</p>
                    <p class="text-gray-500">Use the export buttons on the income/expense reports for downloadable documents.</p>
                </div>
            </div>
        </div>
    </div>
</div>
