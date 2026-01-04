<div class="space-y-6">
    <!-- Header & Filters -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">Reporting Hub</h2>
                <p class="text-sm text-slate-500 mt-1">Blend payroll, budget, and financial insights.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('reports.income') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 hover:bg-emerald-100 transition-colors uppercase tracking-wide">
                    Income Report
                </a>
                <a href="{{ route('reports.expense') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 border border-rose-100 hover:bg-rose-100 transition-colors uppercase tracking-wide">
                    Expense Report
                </a>
            </div>
        </div>

        <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Date Range -->
            <div class="lg:col-span-2 grid grid-cols-2 gap-4 p-4 bg-slate-50/50 rounded-xl border border-slate-100">
                <label class="block group">
                    <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">From</span>
                    <input type="date" wire:model.live="from" 
                           class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-violet-500 focus:ring-violet-500 text-sm">
                </label>
                <label class="block group">
                    <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">To</span>
                    <input type="date" wire:model.live="to" 
                           class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-violet-500 focus:ring-violet-500 text-sm">
                </label>
            </div>

            <!-- Payroll Filters -->
            <div class="p-4 bg-slate-50/50 rounded-xl border border-slate-100 space-y-3">
                <div class="flex gap-2">
                    <input type="number" wire:model.live="periodMonth" placeholder="MM" min="1" max="12" class="w-1/3 rounded-lg border-slate-200 text-sm">
                    <input type="number" wire:model.live="periodYear" placeholder="YYYY" min="2000" max="2100" class="w-2/3 rounded-lg border-slate-200 text-sm">
                </div>
                <select wire:model.live="payrollStatus" class="block w-full rounded-lg border-slate-200 text-sm text-slate-600">
                    <option value="">Any Payroll Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="paid">Paid</option>
                </select>
            </div>

            <!-- Budget Filters -->
            <div class="p-4 bg-slate-50/50 rounded-xl border border-slate-100 space-y-3">
                <div class="flex gap-2">
                    <input type="number" wire:model.live="budgetMonth" placeholder="MM" min="1" max="12" class="w-1/3 rounded-lg border-slate-200 text-sm">
                    <input type="number" wire:model.live="budgetYear" placeholder="YYYY" min="2000" max="2100" class="w-2/3 rounded-lg border-slate-200 text-sm">
                </div>
                <select wire:model.live="budgetStatus" class="block w-full rounded-lg border-slate-200 text-sm text-slate-600">
                    <option value="">Any Budget Status</option>
                    <option value="planned">Planned</option>
                    <option value="approved">Approved</option>
                    <option value="locked">Locked</option>
                </select>
            </div>
        </div>
    </div>


    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Payroll Snapshot -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Payroll Snapshot
                    </h3>
                </div>
                <div class="p-6 grid md:grid-cols-2 gap-6">
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Monthly Net Trend</h4>
                        <div class="space-y-2">
                            @forelse($payroll['monthly'] as $row)
                                <div class="flex items-center justify-between p-2 rounded-lg hover:bg-slate-50 transition-colors">
                                    <span class="text-sm font-medium text-slate-600">{{ $row['period'] }}</span>
                                    <span class="font-bold text-slate-800">${{ number_format($row['total_net'], 2) }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400 italic">No payroll data found.</p>
                            @endforelse
                        </div>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Status Breakdown</h4>
                        <div class="grid grid-cols-1 gap-3">
                            @forelse($payroll['by_status'] as $row)
                                <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/50">
                                    <div class="flex items-center gap-3">
                                        <div class="w-2 h-2 rounded-full {{ $row['status'] === 'paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></div>
                                        <div>
                                            <p class="text-xs font-bold text-slate-700 uppercase">{{ ucfirst($row['status']) }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $row['count'] }} runs</p>
                                        </div>
                                    </div>
                                    <span class="font-bold text-slate-800">${{ number_format($row['total'], 2) }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-400 italic">No status data.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Budget Variances -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                    <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                        <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Budget Variance Insights
                    </h3>
                    <span class="text-xs font-medium text-slate-400">{{ count($budgets) }} budgets analyzed</span>
                </div>
                
                <div class="p-6">
                    @if(count($budgets) === 0)
                        <div class="text-center py-6 text-slate-400">
                            No budgets found for the selected criteria.
                        </div>
                    @else
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach(array_slice($budgets, 0, 6) as $comparison)
                                @php
                                    $budget = $comparison['budget'] ?? [];
                                    $variance = $budget['variance'] ?? 0;
                                    $isOver = $variance > 0;
                                @endphp
                                <div class="p-4 rounded-xl border {{ $isOver ? 'border-rose-100 bg-rose-50/30' : 'border-emerald-100 bg-emerald-50/30' }} transition-all hover:shadow-sm">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="font-bold text-slate-700 text-sm truncate w-2/3" title="{{ $budget['name'] ?? 'Budget' }}">
                                            {{ $budget['name'] ?? 'Unnamed Budget' }}
                                        </h4>
                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded {{ $isOver ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $isOver ? 'OVER' : 'UNDER' }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mb-3">
                                        {{ $budget['department']['name'] ?? 'General' }}
                                    </p>
                                    <div class="flex items-end justify-between">
                                        <span class="text-xs text-slate-400">Variance</span>
                                        <span class="font-bold text-sm {{ $isOver ? 'text-rose-600' : 'text-emerald-600' }}">
                                            ${{ number_format(abs((float) $variance), 2) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column (Financial Statements) -->
        <div class="space-y-6">
            <div class="bg-slate-800 rounded-2xl shadow-lg border border-slate-700 overflow-hidden text-white relative">
                <div class="absolute top-0 right-0 p-4 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"></path></svg>
                </div>
                
                <div class="p-6 relative z-10">
                    <h3 class="text-lg font-bold mb-1">Financial Health</h3>
                    <p class="text-slate-400 text-xs mb-6">Real-time P&L and Balance Sheet snapshots.</p>

                    <!-- Profit & Loss -->
                    <div class="mb-6 space-y-3">
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Profit & Loss</h4>
                        <div class="flex justify-between items-center bg-slate-700/50 p-3 rounded-lg border border-slate-600">
                            <span class="text-sm text-slate-300">Revenue</span>
                            <span class="font-bold text-emerald-400">+${{ number_format($statements['profit_loss']['revenue'] ?? 0, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center bg-slate-700/50 p-3 rounded-lg border border-slate-600">
                            <span class="text-sm text-slate-300">Expenses</span>
                            <span class="font-bold text-rose-400">-${{ number_format($statements['profit_loss']['expenses'] ?? 0, 2) }}</span>
                        </div>
                        <div class="mt-2 pt-2 border-t border-slate-600 flex justify-between items-center">
                            <span class="text-sm font-bold text-white">Net Income</span>
                            <span class="font-bold text-lg {{ ($statements['profit_loss']['net_income'] ?? 0) >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                ${{ number_format($statements['profit_loss']['net_income'] ?? 0, 2) }}
                            </span>
                        </div>
                    </div>

                    <!-- Balance Sheet -->
                    <div class="space-y-3">
                        <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider flex justify-between">
                            Balance Sheet
                            <span class="font-normal normal-case">{{ $statements['balance_sheet']['as_of'] ?? now()->toDateString() }}</span>
                        </h4>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="bg-indigo-900/50 p-2 rounded border border-indigo-500/30 text-center">
                                <p class="text-[10px] text-indigo-300 uppercase">Assets</p>
                                <p class="font-bold text-sm">${{ number_format($statements['balance_sheet']['assets'] ?? 0, 0) }}</p>
                            </div>
                            <div class="bg-indigo-900/50 p-2 rounded border border-indigo-500/30 text-center">
                                <p class="text-[10px] text-indigo-300 uppercase">Liabilities</p>
                                <p class="font-bold text-sm text-rose-300">${{ number_format($statements['balance_sheet']['liabilities'] ?? 0, 0) }}</p>
                            </div>
                        </div>
                        <div class="text-center mt-2">
                             <p class="text-[10px] text-slate-400 uppercase">Total Equity</p>
                             <p class="font-bold text-base text-cyan-400">${{ number_format($statements['balance_sheet']['equity'] ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-violet-600 to-purple-700 rounded-2xl shadow-lg p-5 text-white">
                <div class="flex items-start gap-4">
                    <div class="p-2 bg-white/20 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Download Reports</h4>
                        <p class="text-xs text-violet-100 mt-1 mb-3">Get detailed PDFs for offline analysis.</p>
                        <div class="flex gap-2">
                             <button class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded text-xs transition-colors">Income PDF</button>
                             <button class="px-3 py-1.5 bg-white/20 hover:bg-white/30 rounded text-xs transition-colors">Expense PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
