<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-900">Snapshot ({{ $periodLabel }})</h3>
            <p class="text-sm text-gray-500">Live KPIs powered by income, expense, payroll, and budget data.</p>
        </div>
        <div class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
            Auto refreshed on mount
        </div>
    </div>

    <div class="grid gap-4 grid-cols-1 md:grid-cols-2 xl:grid-cols-4">
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <p class="text-sm text-gray-500">Income this month</p>
            <p class="text-2xl font-bold text-green-600">${{ number_format($monthlyIncome, 2) }}</p>
        </div>
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <p class="text-sm text-gray-500">Expense this month</p>
            <p class="text-2xl font-bold text-red-600">${{ number_format($monthlyExpense, 2) }}</p>
        </div>
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <p class="text-sm text-gray-500">Net income</p>
            <p class="text-2xl font-bold text-indigo-600">${{ number_format($netIncome, 2) }}</p>
        </div>
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <p class="text-sm text-gray-500">Payroll spend (paid)</p>
            <p class="text-2xl font-bold text-purple-600">${{ number_format($payrollSpend, 2) }}</p>
        </div>
    </div>

    <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <p class="text-sm text-gray-500">Active budgets</p>
            <p class="text-4xl font-bold text-gray-900">{{ $activeBudgets }}</p>
            <p class="text-sm text-gray-500 mt-2">Budget alerts open: <span class="font-semibold">{{ $budgetAlerts }}</span></p>
        </div>
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <p class="text-sm text-gray-500">Net margin</p>
            <p class="text-4xl font-bold text-gray-900">
                {{ $monthlyIncome > 0 ? number_format(($netIncome / max($monthlyIncome, 1)) * 100, 2) : '0.00' }}%
            </p>
            <p class="text-sm text-gray-500 mt-2">Comparison against income</p>
        </div>
    </div>
</div>
