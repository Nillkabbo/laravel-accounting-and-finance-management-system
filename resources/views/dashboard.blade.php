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

    <div class="py-6 space-y-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <livewire:dashboard.summary />
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <livewire:dashboard.recent-activities />
            </div>
            <div class="space-y-6">
                <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                    <h3 class="text-lg font-semibold text-gray-900">Quick actions</h3>
                    <p class="text-sm text-gray-500">Deep links to income, expense, payroll, and reporting modules.</p>
                    <div class="mt-4 space-y-2">
                        <a href="#" class="block px-3 py-2 rounded-md text-sm font-medium text-blue-600 bg-blue-50 border border-blue-100">Manage incomes</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-sm font-medium text-red-600 bg-red-50 border border-red-100">Approve expenses</a>
                        <a href="#" class="block px-3 py-2 rounded-md text-sm font-medium text-indigo-600 bg-indigo-50 border border-indigo-100">View reports</a>
                    </div>
                </div>
                <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                    <h3 class="text-lg font-semibold text-gray-900">System status</h3>
                    <p class="text-sm text-gray-500">Monitor audits, backups, and settings from the sidebar.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
