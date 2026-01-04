<div class="space-y-6">
    <!-- Filters Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Budgets Overview</h2>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-500">{{ $budgets->total() }} budgets found</span>
                <div class="px-3 py-1 bg-amber-50 text-amber-700 text-xs font-semibold rounded-full border border-amber-100 uppercase tracking-wider">
                    Planning
                </div>
                <button wire:click="create" class="inline-flex items-center gap-2 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition-colors duration-150 ml-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    New Budget
                </button>
            </div>
        </div>

        <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Search</span>
                <input type="search" wire:model.debounce.400ms="search" placeholder="Budget name or code..." 
                       class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
            </label>
            
            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Department</span>
                <select wire:model="departmentId" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </label>

            <div class="grid grid-cols-2 gap-2">
                <label class="block group">
                    <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Month</span>
                    <input type="number" min="1" max="12" wire:model="periodMonth" placeholder="M"
                           class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                </label>
                <label class="block group">
                    <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Year</span>
                    <input type="number" min="2000" max="2100" wire:model="periodYear" placeholder="YYYY"
                           class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                </label>
            </div>

            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Status</span>
                <select wire:model="status" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                    <option value="">All Statuses</option>
                    <option value="planned">Planned</option>
                    <option value="approved">Approved</option>
                    <option value="locked">Locked</option>
                </select>
            </label>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/30">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Open Budgets</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Comparison of allocated vs actual spending</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/80">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Budget</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Period</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Budgeted</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actual</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Variance</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-slate-50">
                            @forelse($budgets as $budget)
                                @php
                                    $comparison = $comparisons[$budget->id] ?? null;
                                    $summary = $comparison['budget'] ?? [];
                                    $variance = $summary['variance'] ?? 0;
                                    $items = $comparison['items'] ?? [];
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors group">
                                    <td class="px-4 py-3">
                                        <p class="font-semibold text-sm text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $budget->name }}</p>
                                        <p class="text-xs text-slate-400 truncate max-w-[150px]">{{ $budget->department->name ?? 'General' }}</p>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-xs text-slate-500 font-medium">
                                        {{ $budget->period_month ? str_pad($budget->period_month, 2, '0', STR_PAD_LEFT) : '--' }}/{{ $budget->period_year ?? '--' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $budget->status === 'approved' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : ($budget->status === 'planned' ? 'bg-amber-50 text-amber-700 border border-amber-100' : 'bg-slate-100 text-slate-600 border border-slate-200') }}">
                                            {{ ucfirst($budget->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-semibold text-slate-700">
                                        ${{ number_format($summary['total_budgeted'] ?? $budget->total_amount ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm text-slate-500">
                                        ${{ number_format($summary['total_actual'] ?? 0, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-bold {{ $variance > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                        ${{ number_format((float) $variance, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-sm font-medium">
                                        <button wire:click="edit({{ $budget->id }})" class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</button>
                                        <button wire:click="delete({{ $budget->id }})" wire:confirm="Are you sure?" class="text-rose-600 hover:text-rose-900">Delete</button>
                                    </td>
                                </tr>
                                <!-- Nested Items Detail -->
                                <tr class="bg-slate-50/30">
                                    <td colspan="7" class="px-4 py-2 border-b border-slate-100">
                                        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                            @forelse($items as $item)
                                                <div class="rounded-xl border border-slate-200 bg-white p-2.5 shadow-sm hover:shadow-md transition-shadow">
                                                    <div class="flex justify-between items-start mb-1">
                                                        <p class="font-semibold text-xs text-slate-700 truncate" title="{{ $item['chart_of_account']['name'] ?? 'Account' }}">
                                                            {{ $item['chart_of_account']['name'] ?? 'Account' }}
                                                        </p>
                                                        <span class="text-[10px] font-bold {{ ($item['variance'] ?? 0) > 0 ? 'text-rose-500' : 'text-emerald-500' }}">
                                                            {{ ($item['variance'] ?? 0) > 0 ? '+' : '' }}{{ number_format($item['variance'] ?? 0, 0) }}
                                                        </span>
                                                    </div>
                                                    <div class="flex justify-between text-[10px] text-slate-400">
                                                        <span>Alloc: ${{ number_format($item['allocated_amount'] ?? 0, 0) }}</span>
                                                        <span>Act: ${{ number_format($item['actual_amount'] ?? 0, 0) }}</span>
                                                    </div>
                                                    <!-- Mini Progress Bar -->
                                                    @php
                                                        $alloc = $item['allocated_amount'] ?? 1;
                                                        $actual = $item['actual_amount'] ?? 0;
                                                        $percent = $alloc > 0 ? min(($actual / $alloc) * 100, 100) : 0;
                                                        $color = $percent > 100 ? 'bg-rose-500' : ($percent > 80 ? 'bg-amber-400' : 'bg-emerald-400');
                                                    @endphp
                                                    <div class="w-full bg-slate-100 rounded-full h-1 mt-1.5 overflow-hidden">
                                                        <div class="{{ $color }} h-1 rounded-full" style="width: {{ $percent }}%"></div>
                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-span-full text-center py-2 text-xs text-slate-400 italic">No line items recorded.</div>
                                            @endforelse
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                        <div class="flex flex-col items-center">
                                            <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            <span class="font-medium">No budgets found</span>
                                            <span class="text-xs">Adjust filters to see results.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $budgets->links() }}
                </div>
            </div>
        </div>

        <!-- Right Sidebar (Alerts) -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-white">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        Alerts Board
                    </h3>
                    <span class="text-[10px] bg-rose-50 text-rose-600 px-2 py-0.5 rounded-full border border-rose-100 font-bold">{{ $alerts->count() }}</span>
                </div>
                <div class="p-4 space-y-3 max-h-[500px] overflow-y-auto custom-scrollbar">
                    @forelse($alerts as $alert)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-3 hover:bg-white hover:border-indigo-200 hover:shadow-sm transition-all duration-200 group">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-bold text-slate-700 truncate max-w-[120px]" title="{{ $alert->budget->name }}">{{ $alert->budget->name }}</span>
                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $alert->status === 'open' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ strtoupper($alert->status ?? 'ALERT') }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mb-2 truncate" title="{{ $alert->budgetItem->chartOfAccount->name }}">
                                {{ $alert->budgetItem->chartOfAccount->name ?? 'Unknown Account' }}
                            </p>
                            <div class="flex items-end justify-between">
                                <div>
                                    <p class="text-[10px] text-slate-400 uppercase tracking-wide">Variance</p>
                                    <p class="text-sm font-bold text-rose-600">${{ number_format($alert->variance, 0) }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-slate-400 flex items-center gap-1 group-hover:text-indigo-500 transition-colors cursor-pointer">
                                        Review <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6">
                            <svg class="w-8 h-8 text-slate-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-xs text-slate-400">All clear! No active alerts.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-gradient-to-br from-indigo-600 to-violet-700 rounded-2xl shadow-lg p-5 text-white">
                <h4 class="font-bold text-sm mb-2 opacity-90">Budgeting Tips</h4>
                <p class="text-xs text-indigo-100 leading-relaxed mb-3">
                    Use the comparison view to spot variances early. Adjust allocations before locking the budget to prevent overspending alerts.
                </p>
                <button class="w-full py-2 bg-white/10 hover:bg-white/20 border border-white/20 rounded-lg text-xs font-semibold transition-colors">
                    View Guidelines
                </button>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div x-data="{ show: @entangle('showModal') }" x-show="show" class="relative z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" x-show="show"></div>
        <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg" x-show="show" @click.away="show = false">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <h3 class="text-lg font-semibold leading-6 text-slate-900" id="modal-title">
                                    {{ $budgetId ? 'Edit Budget' : 'New Budget' }}
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700">Budget Name</label>
                                        <input type="text" wire:model="formSection.name" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g. Q4 Marketing Budget">
                                        @error('formSection.name') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-slate-700">Month</label>
                                            <select wire:model="formSection.period_month" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                @foreach(range(1,12) as $m)
                                                    <option value="{{ $m }}">{{ $m }}</option>
                                                @endforeach
                                            </select>
                                            @error('formSection.period_month') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-slate-700">Year</label>
                                            <input type="number" wire:model="formSection.period_year" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            @error('formSection.period_year') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700">Department</label>
                                        <select wire:model="formSection.department_id" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="">Select Department</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('formSection.department_id') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700">Total Amount</label>
                                        <div class="relative mt-1 rounded-md shadow-sm">
                                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                                <span class="text-slate-500 sm:text-sm">$</span>
                                            </div>
                                            <input type="number" step="0.01" wire:model="formSection.total_amount" class="block w-full rounded-md border-slate-300 pl-7 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>
                                        @error('formSection.total_amount') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700">Status</label>
                                        <select wire:model="formSection.status" class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            <option value="planned">Planned</option>
                                            <option value="approved">Approved</option>
                                            <option value="rejected">Rejected</option>
                                        </select>
                                        @error('formSection.status') <span class="text-rose-500 text-xs">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <button type="button" wire:click="save" class="inline-flex w-full justify-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto">Save</button>
                        <button type="button" wire:click="$set('showModal', false)" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 sm:mt-0 sm:w-auto">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
