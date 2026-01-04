<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-slate-800 tracking-tight">Financial Snapshot <span class="text-slate-400 font-normal text-lg">/ {{ $periodLabel }}</span></h3>
            <p class="text-sm text-slate-500">Real-time performance metrics and key indicators.</p>
        </div>
        <div class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-bold border border-emerald-100 flex items-center gap-1">
            <span class="relative flex h-2 w-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            LIVE
        </div>
    </div>

    <!-- Key Metrics Grid -->
    <div class="grid gap-6 grid-cols-1 md:grid-cols-2 xl:grid-cols-4">
        <!-- Income -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium text-slate-500">Income</p>
                <div class="p-2 bg-emerald-50 rounded-lg text-emerald-600 group-hover:bg-emerald-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-800 tracking-tight">${{ number_format($monthlyIncome, 2) }}</p>
            <div class="mt-2 flex items-center text-xs text-emerald-600 font-medium">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                <span>+12.5%</span> <span class="text-slate-400 ml-1 font-normal">vs last month</span>
            </div>
        </div>

        <!-- Expenses -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium text-slate-500">Expenses</p>
                <div class="p-2 bg-rose-50 rounded-lg text-rose-600 group-hover:bg-rose-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-800 tracking-tight">${{ number_format($monthlyExpense, 2) }}</p>
            <div class="mt-2 flex items-center text-xs text-rose-600 font-medium">
                 <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                <span>+2.1%</span> <span class="text-slate-400 ml-1 font-normal">vs last month</span>
            </div>
        </div>

        <!-- Net Income -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-200 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 blur-xl group-hover:opacity-100 transition-opacity"></div>
            <div class="flex items-center justify-between mb-4 relative">
                <p class="text-sm font-medium text-slate-500">Net Income</p>
                <div class="p-2 bg-indigo-50 rounded-lg text-indigo-600 group-hover:bg-indigo-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-indigo-600 tracking-tight relative">${{ number_format($netIncome, 2) }}</p>
            <div class="w-full bg-slate-100 rounded-full h-1 mt-4">
                <div class="bg-indigo-500 h-1 rounded-full" style="width: 70%"></div>
            </div>
        </div>

        <!-- Payroll -->
        <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-md transition-all duration-200">
             <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-medium text-slate-500">Payroll Spend</p>
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600 group-hover:bg-blue-100 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-slate-800 tracking-tight">${{ number_format($payrollSpend, 2) }}</p>
            <div class="mt-2 text-xs text-slate-400">Processed this month</div>
        </div>
    </div>

    <!-- Secondary Metrics -->
    <div class="grid gap-6 grid-cols-1 md:grid-cols-2">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Active Budgets</p>
                <div class="flex items-end gap-2">
                    <p class="text-3xl font-bold text-slate-800">{{ $activeBudgets }}</p>
                    <span class="text-sm text-slate-400 mb-1">tracked</span>
                </div>
            </div>
             <div class="px-4 py-2 bg-amber-50 text-amber-700 rounded-lg border border-amber-100 text-sm font-medium flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                Alerts: {{ $budgetAlerts }}
            </div>
        </div>

        <div class="bg-indigo-900 rounded-2xl p-6 shadow-lg shadow-indigo-900/20 text-white relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-800 to-indigo-950"></div>
            <div class="relative flex items-center justify-between">
                 <div>
                    <p class="text-indigo-200 text-sm font-medium">Net Margin</p>
                    <p class="text-3xl font-bold text-white mt-1">
                        {{ $monthlyIncome > 0 ? number_format(($netIncome / max($monthlyIncome, 1)) * 100, 2) : '0.00' }}%
                    </p>
                 </div>
                 <div class="h-12 w-12 rounded-full bg-white/10 flex items-center justify-center backdrop-blur-sm">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                 </div>
            </div>
             <p class="relative text-xs text-indigo-300 mt-2">Comparison against total income</p>
        </div>
    </div>
</div>
