<div class="space-y-6">
    <!-- Filters & Actions -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight flex items-center gap-2">
                    <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </span>
                    Revenue Report
                </h2>
                <p class="text-sm text-slate-500 mt-1 ml-11">Filter, analyze, and export your income data.</p>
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
                       class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            </label>
            <label class="block group">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">To</span>
                <input type="date" wire:model.defer="to" 
                       class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
            </label>
            <label class="block">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">Category</span>
                <select wire:model="categoryId" class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="block text-xs font-bold text-slate-400 mb-1.5 uppercase tracking-wider">Source</span>
                <select wire:model="sourceId" class="block w-full rounded-lg border-slate-200 bg-white text-slate-700 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    <option value="">All Sources</option>
                    @foreach($sources as $source)
                        <option value="{{ $source->id }}">{{ $source->name }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <!-- Export Status Messages -->
        <div class="mt-4">
            @if($exporting)
                <div class="text-xs text-slate-500 flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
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
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Monthly Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Monthly Trends</h3>
            </div>
            <div class="p-4 space-y-2 max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($monthly as $row)
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-slate-50 transition-colors">
                        <span class="text-sm font-medium text-slate-600">{{ $row['period'] }}</span>
                        <span class="font-bold text-emerald-600">+${{ number_format($row['total'], 2) }}</span>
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
                        <span class="font-bold text-emerald-600">+${{ number_format($row['total'], 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-sm">No data available</div>
                @endforelse
            </div>
        </div>

        <!-- Category Panel -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Top Categories</h3>
            </div>
            <div class="p-4 space-y-2 max-h-80 overflow-y-auto custom-scrollbar">
                @forelse($byCategory as $index => $row)
                    <div class="flex justify-between items-center p-2 rounded-lg hover:bg-slate-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <span class="text-xs font-mono text-slate-300 w-4">{{ $index + 1 }}</span>
                            <span class="text-sm font-medium text-slate-700">{{ $row['category'] }}</span>
                        </div>
                        <span class="font-bold text-emerald-600">+${{ number_format($row['total'], 2) }}</span>
                    </div>
                @empty
                    <div class="text-center py-6 text-slate-400 text-sm">No data available</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Source Breakdown -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 bg-slate-50/30">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Revenue Sources</h3>
        </div>
        <div class="p-6">
            <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                @forelse($bySource as $row)
                    <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100 flex flex-col items-center justify-center text-center hover:shadow-sm transition-all hover:-translate-y-0.5">
                        <p class="font-bold text-emerald-800 text-sm mb-1">{{ $row['source'] }}</p>
                        <p class="text-lg font-bold text-emerald-600 py-1">${{ number_format($row['total'], 2) }}</p>
                    </div>
                @empty
                    <div class="col-span-full text-center py-6 text-slate-400 text-sm">No source data available</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
