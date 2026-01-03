<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Expense Reports</h3>
            <p class="text-sm text-gray-500">Monthly/Yearly/budget insights</p>
        </div>
        <div class="mt-4 grid gap-3 grid-cols-1 md:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">From</span>
                <input type="date" wire:model.defer="from" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">To</span>
                <input type="date" wire:model.defer="to" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Department</span>
                <select wire:model="departmentId" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">All</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Status</span>
                <select wire:model="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    <option value="">Any</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="paid">Paid</option>
                    <option value="rejected">Rejected</option>
                </select>
            </label>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Export spending report</h3>
                <p class="text-sm text-gray-500">Request Excel or PDF dashboards created from the report service.</p>
            </div>
            <div class="flex items-center gap-2">
                <button
                    wire:click="exportReport('excel')"
                    wire:loading.attr="disabled"
                    wire:target="exportReport('excel')"
                    class="px-4 py-2 rounded-md text-sm font-medium text-white bg-red-600 hover:bg-red-700 disabled:bg-red-300"
                >
                    Export Excel
                </button>
                <button
                    wire:click="exportReport('pdf')"
                    wire:loading.attr="disabled"
                    wire:target="exportReport('pdf')"
                    class="px-4 py-2 rounded-md text-sm font-medium text-white bg-gray-800 hover:bg-gray-900 disabled:bg-gray-400"
                >
                    Export PDF
                </button>
            </div>
        </div>
        <div class="mt-3 text-sm text-gray-600">
            @if($exporting)
                <p class="text-gray-500">Preparing export…</p>
            @elseif($exportLink)
                <p>
                    <span class="text-green-600 font-semibold">Export ready:</span>
                    <a href="{{ $exportLink }}" target="_blank" class="underline text-indigo-600">Download</a>
                </p>
            @endif
            @if($exportMessage)
                <p class="text-red-600">{{ $exportMessage }}</p>
            @endif
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Monthly</h4>
            <ul class="mt-3 space-y-2 text-sm text-gray-700">
                @forelse($monthly as $row)
                    <li class="flex justify-between">
                        <span>{{ $row['period'] }}</span>
                        <span class="font-semibold text-red-600">${{ number_format($row['total'], 2) }}</span>
                    </li>
                @empty
                    <li class="text-gray-400">No data</li>
                @endforelse
            </ul>
        </div>
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Yearly</h4>
            <ul class="mt-3 space-y-2 text-sm text-gray-700">
                @forelse($yearly as $row)
                    <li class="flex justify-between">
                        <span>{{ $row['year'] }}</span>
                        <span class="font-semibold text-red-600">${{ number_format($row['total'], 2) }}</span>
                    </li>
                @empty
                    <li class="text-gray-400">No data</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">By category</h4>
            <ul class="mt-3 space-y-2 text-sm text-gray-700">
                @forelse($byCategory as $row)
                    <li class="flex justify-between">
                        <span>{{ $row['category'] }}</span>
                        <span class="font-semibold text-red-600">${{ number_format($row['total'], 2) }}</span>
                    </li>
                @empty
                    <li class="text-gray-400">No data</li>
                @endforelse
            </ul>
        </div>
        <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
            <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">By department</h4>
            <ul class="mt-3 space-y-2 text-sm text-gray-700">
                @forelse($byDepartment as $row)
                    <li class="flex justify-between">
                        <span>{{ $row['department'] }}</span>
                        <span class="font-semibold text-red-600">${{ number_format($row['total'], 2) }}</span>
                    </li>
                @empty
                    <li class="text-gray-400">No data</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Status breakdown</h4>
        <div class="mt-3 grid gap-3 sm:grid-cols-2 md:grid-cols-3">
            @forelse($byStatus as $row)
                <div class="rounded-lg border border-gray-200 p-3 text-sm">
                    <p class="text-gray-500">{{ ucfirst($row['status']) }}</p>
                    <p class="text-lg font-semibold text-red-600">${{ number_format($row['total'], 2) }}</p>
                    <p class="text-xs text-gray-400">{{ $row['count'] }} entries</p>
                </div>
            @empty
                <div class="text-gray-400">No status data</div>
            @endforelse
        </div>
    </div>
</div>
