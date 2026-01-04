<div class="space-y-6">
    <!-- Filters Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Payroll Management</h2>
            <div class="px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full border border-indigo-100">
                Operations
            </div>
        </div>
        
        <div class="grid gap-5 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Period Year</span>
                <input type="number" wire:model.live="periodYear" min="2000" max="2100" placeholder="Year" 
                       class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
            </label>
            
            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Period Month</span>
                <select wire:model.live="periodMonth" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                    <option value="">All months</option>
                    @foreach(range(1,12) as $month)
                        <option value="{{ $month }}">{{ DateTime::createFromFormat('!m', $month)->format('F') }}</option>
                    @endforeach
                </select>
            </label>
            
            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Employee</span>
                <select wire:model.live="employeeId" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                    <option value="">All employees</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->user->name }}</option>
                    @endforeach
                </select>
            </label>
            
            <label class="block group">
                <span class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider group-hover:text-indigo-600 transition-colors">Status</span>
                <select wire:model.live="status" 
                        class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 sm:text-sm">
                    <option value="">All statuses</option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="rejected">Rejected</option>
                    <option value="draft">Draft</option>
                </select>
            </label>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Period</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Employee</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Gross</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Net Salary</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Created</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-100">
                    @forelse($payrolls as $payroll)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150 group">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600 font-medium">
                                {{ $payroll->period_year }}-{{ str_pad($payroll->period_month, 2, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-slate-800">{{ $payroll->employee?->user->name }}</span>
                                <span class="text-xs text-slate-400 block">{{ $payroll->employee?->employee_id }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                ${{ number_format($payroll->gross_salary, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md border border-emerald-100">
                                    ${{ number_format($payroll->net_salary, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = match($payroll->status) {
                                        'paid' => 'bg-blue-50 text-blue-700 border-blue-100',
                                        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-100',
                                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full border {{ $statusClasses }} inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full {{ str_replace(['bg-', 'text-', 'border-'], 'bg-', $statusClasses) }} opacity-50"></span>
                                    {{ ucfirst($payroll->status ?? 'draft') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $payroll->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <p class="font-medium">No payroll records found</p>
                                    <p class="text-sm text-slate-400 mt-1">Try adjusting your filters or create a new payroll run.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($payrolls->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $payrolls->links() }}
            </div>
        @endif
    </div>
</div>
