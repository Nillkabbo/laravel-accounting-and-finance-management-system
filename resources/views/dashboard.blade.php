<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Dashboard') }}
                </h2>
                <p class="text-sm text-gray-500">Livewire-powered operational view</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div>
            <livewire:dashboard.summary />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <livewire:dashboard.recent-activities />
            </div>
            <div class="space-y-6">
                <!-- Quick Actions Card -->
                <div class="bg-white/60 backdrop-blur-sm rounded-2xl border border-white shadow-sm p-6 transition-all duration-200 hover:shadow-md">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-800 tracking-tight">Quick actions</h3>
                        <span class="p-2 bg-indigo-50 rounded-lg text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </span>
                    </div>
                    <p class="text-sm text-slate-500 mb-6">Access frequently used financial tools and reports.</p>
                    <div class="space-y-3">
                        <a href="{{ route('income.index') }}" class="group flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-blue-50 to-blue-50/50 border border-blue-100 hover:from-blue-100 hover:to-blue-50 transition-all duration-200">
                            <span class="text-sm font-semibold text-blue-700">Manage Incomes</span>
                            <svg class="w-4 h-4 text-blue-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                        <a href="{{ route('ui.expenses.index') }}" class="group flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-red-50 to-red-50/50 border border-red-100 hover:from-red-100 hover:to-red-50 transition-all duration-200">
                            <span class="text-sm font-semibold text-red-700">Approve Expenses</span>
                            <svg class="w-4 h-4 text-red-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                        <a href="{{ route('reports.index') }}" class="group flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-indigo-50 to-indigo-50/50 border border-indigo-100 hover:from-indigo-100 hover:to-indigo-50 transition-all duration-200">
                            <span class="text-sm font-semibold text-indigo-700">View Reports</span>
                            <svg class="w-4 h-4 text-indigo-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>

                <!-- System Status Card -->
                <div class="bg-white/60 backdrop-blur-sm rounded-2xl border border-white shadow-sm p-6">
                    <h3 class="text-lg font-bold text-slate-800 tracking-tight mb-2">System Health</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                                <span class="text-sm font-medium text-emerald-800">Operational</span>
                            </div>
                            <span class="text-xs text-emerald-600 font-mono">100%</span>
                        </div>
                        <p class="text-xs text-slate-400">
                            Last backup: <span class="font-medium text-slate-600">2 hours ago</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
