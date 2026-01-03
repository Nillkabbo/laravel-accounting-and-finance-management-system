<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4 space-y-3">
        <h3 class="text-lg font-semibold text-gray-900">Payroll filters</h3>
        <div class="grid gap-3 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Period year</span>
                <input type="number" wire:model="periodYear" min="2000" max="2100" placeholder="2026" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Period month</span>
                <select wire:model="periodMonth" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Any month</option>
                    @foreach(range(1,12) as $month)
                        <option value="{{ $month }}">{{ DateTime::createFromFormat('!m', $month)->format('F') }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Employee</span>
                <select wire:model="employeeId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All employees</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->employee_id }} – {{ $employee->user->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Status</span>
                <select wire:model="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Any status</option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="rejected">Rejected</option>
                    <option value="draft">Draft</option>
                </select>
            </label>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Period</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Employee</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Gross</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Net</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Created</th>
            </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
            @forelse($payrolls as $payroll)
                <tr>
                    <td class="px-3 py-2 text-sm text-gray-700">{{ $payroll->period_year }}-{{ str_pad($payroll->period_month, 2, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-3 py-2 text-sm text-gray-700">{{ $payroll->employee?->employee_id }} – {{ $payroll->employee?->user->name }}</td>
                    <td class="px-3 py-2 text-sm font-semibold text-gray-800">${{ number_format($payroll->gross_salary, 2) }}</td>
                    <td class="px-3 py-2 text-sm font-semibold text-green-600">${{ number_format($payroll->net_salary, 2) }}</td>
                    <td class="px-3 py-2 text-sm">
                        <span class="px-2 py-1 text-xs rounded-full border {{ $payroll->status === 'paid' ? 'border-blue-200 text-blue-700' : 'border-gray-200 text-gray-600' }}">
                            {{ ucfirst($payroll->status ?? 'draft') }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-sm text-gray-500">{{ $payroll->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-6 text-center text-sm text-gray-500">No payroll data yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="flex justify-end">
        {{ $payrolls->links() }}
    </div>
</div>
