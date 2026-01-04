<div class="space-y-6">
    <!-- Filters & Actions -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight flex items-center gap-2">
                    <span class="p-2 rounded-lg bg-rose-50 text-rose-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </span>
                    Expense Report
                </h2>
                <p class="text-sm text-slate-500 mt-1 ml-11">Analyze spending patterns, departments, and budgets.</p>
            </div>
            
            <div class="flex gap-3">
                <button wire:click="exportReport('excel')" wire:loading.attr="disabled"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 bg-slate-50 border border-slate-200 hover:bg-slate-100 transition-colors uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Excel
                </button>
                <button wire:click="exportReport('pdf')" wire:loading.attr="disabled"
                        class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-700 shadow-md shadow-slate-200 transition-all uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    PDF
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 bg-slate-50/50 rounded-xl border border-slate-100">
            <label class="block group">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">From</span>
                <input type="date" wire:model.defer="from" 
                       class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-rose-500 focus:ring-rose-500 text-sm">
            </label>
            <label class="block group">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">To</span>
                <input type="date" wire:model.defer="to" 
                       class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-rose-500 focus:ring-rose-500 text-sm">
            </label>
            <label class="block">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">Department</span>
                <select wire:model="departmentId" class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-rose-500 focus:ring-rose-500 text-sm">
                    <option value="">All Departments</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">Status</span>
                <select wire:model="status" class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-rose-500 focus:ring-rose-500 text-sm">
                    <option value="">Any Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="paid">Paid</option>
                    <option value="rejected">Rejected</option>
                </select>
            </label>
        </div>

        <!-- Export Status Messages -->
        <div class="mt-4">
            @if($exporting)
                <div class="text-xs text-slate-500 flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-rose-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Generating report...
                </div>
            @elseif($exportLink)
                <div class="text-sm">
                    <span class="text-emerald-600 font-bold">Export Ready:</span>
                    <a href="{{ $exportLink }}" target="_blank" class="underline text-slate-600 hover:text-emerald-600 ml-1">Download File</a>
                </div>
            @endif
            @if($exportMessage)
                <p class="text-xs text-rose-500 font-medium mt-2">{{ $exportMessage }}</p>
            @endif
        </div>
    </div>

    <!-- Analytics Grid -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Monthly Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Monthly Trends</h3>
            </div>
            <div class="p-4 space-y-2 max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($monthly as $row)
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <span class="text-sm font-medium text-slate-600">{{ $row['period'] }}</span>
                        <span class="font-bold text-rose-600">${{ number_format($row['total'], 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-sm">No data available</div>
                @endforelse
            </div>
        </div>

        <!-- Yearly Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Yearly Overview</h3>
            </div>
            <div class="p-4 space-y-2 max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($yearly as $row)
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <span class="text-sm font-medium text-slate-600">{{ $row['year'] }}</span>
                        <span class="font-bold text-rose-600">${{ number_format($row['total'], 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-sm">No data available</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Breakdown Grid -->
    <div class="grid gap-6 lg:grid-cols-2">
        <!-- Category Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">By Category</h3>
            </div>
            <div class="p-4 space-y-2 max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($byCategory as $row)
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <span class="text-sm font-medium text-slate-600">{{ $row['category'] }}</span>
                        <span class="font-bold text-rose-600">${{ number_format($row['total'], 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-sm">No data available</div>
                @endforelse
            </div>
        </div>

        <!-- Department Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">By Department</h3>
            </div>
            <div class="p-4 space-y-2 max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($byDepartment as $row)
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <span class="text-sm font-medium text-slate-600">{{ $row['department'] }}</span>
                        <span class="font-bold text-rose-600">${{ number_format($row['total'], 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-sm">No data available</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Status Breakdown -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status Breakdown</h3>
        </div>
        <div class="p-6">
            <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @forelse($byStatus as $row)
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex flex-col items-center justify-center text-center hover:shadow-sm transition-all hover:-translate-y-0.5">
                        <p class="font-bold text-slate-700 text-sm mb-1 uppercase">{{ ucfirst($row['status']) }}</p>
                        <p class="text-lg font-bold text-rose-600 py-1">${{ number_format($row['total'], 2) }}</p>
                        <span class="text-[10px] text-slate-400 bg-white px-2 py-0.5 rounded-full border border-slate-200">{{ $row['count'] }} entries</span>
                    </div>
                @empty
                    <div class="col-span-full text-center py-6 text-slate-400 text-sm">No status data available</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
