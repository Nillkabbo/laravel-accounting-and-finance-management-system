<x-slot name="header">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <p class="text-sm text-gray-500">Livewire full-page experience</p>
        </div>
    </div>
</x-slot>

<div class="py-6 space-y-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-panel-section title="Summary Snapshot" description="Income, expense, payroll, and balance highlights drive the rest of the workspace.">
            <livewire:dashboard.summary />
        </x-panel-section>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <x-panel-section title="Recent activities" description="Audit log entries and system events keep you aware of what changed today.">
                <livewire:dashboard.recent-activities />
            </x-panel-section>
        </div>
        <div class="space-y-6">
            <x-panel-section title="Quick actions" description="Jump to the modules you operate most often." actions="
                <a href='{{ route('income.index') }}' class='px-3 py-1 text-xs font-semibold text-blue-600 bg-blue-50 rounded-full border border-blue-100 transition'>Incomes</a>
            ">
                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('income.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md border border-blue-100 bg-blue-50 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                        <svg class="h-4 w-4 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"></path>
                            <path d="M9 17V9m4 8V13m4 4V7"></path>
                        </svg>
                        Manage incomes
                    </a>
                    <a href="{{ route('ui.expenses.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md border border-red-100 bg-red-50 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                        <svg class="h-4 w-4 text-red-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8V16m0-12V4m-4 5h8m-12 5h12"></path>
                            <path d="M4 18h16"></path>
                        </svg>
                        Approve expenses
                    </a>
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md border border-indigo-100 bg-indigo-50 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">
                        <svg class="h-4 w-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 5h12"></path>
                            <path d="M6 11h12"></path>
                            <path d="M6 17h12"></path>
                        </svg>
                        View reports
                    </a>
                    <a href="{{ route('ui.budgets.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-md border border-amber-100 bg-amber-50 text-sm font-semibold text-amber-700 transition hover:bg-amber-100">
                        <svg class="h-4 w-4 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 7h16l-2.5 11h-11z"></path>
                            <path d="M9 11h4m-4 4h4"></path>
                        </svg>
                        View budgets
                    </a>
                </div>
            </x-panel-section>
            <x-panel-section title="System status" description="Backups, audits, and system settings are visible from the navigation tray.">
                <p class="text-sm text-gray-500">All services operating within expected thresholds. No pending audits or backups.</p>
            </x-panel-section>
        </div>
    </div>
</div>
