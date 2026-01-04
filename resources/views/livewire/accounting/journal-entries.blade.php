<div class="space-y-6">
    <div class="grid gap-6 lg:grid-cols-3">
        <!-- Entry Form -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800 tracking-tight">New Journal Entry</h2>
                        <p class="text-xs text-slate-500 mt-1">Double-entry bookkeeping records.</p>
                    </div>
                    <div class="px-3 py-1 bg-cyan-50 text-cyan-700 text-xs font-semibold rounded-full border border-cyan-100 uppercase tracking-wider">
                        Manual Entry
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wider">Description / Note</label>
                        <input type="text" wire:model.defer="description" placeholder="e.g. Monthly Accrual Adjustment"
                               class="block w-full rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-cyan-500 focus:ring-cyan-500 focus:bg-white transition-all duration-200 sm:text-sm">
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold text-slate-700">Line Items</h3>
                            <button type="button" wire:click="addRow" 
                                    class="text-xs font-semibold text-cyan-600 hover:text-cyan-700 hover:bg-cyan-50 px-2 py-1 rounded transition-colors flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                Add Line
                            </button>
                        </div>
                        
                        <div class="space-y-3 bg-slate-50/50 rounded-xl p-3 border border-slate-100">
                            @foreach($items as $index => $row)
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start group relative">
                                    <div class="md:col-span-1 flex items-center justify-center pt-2.5">
                                        <span class="text-xs font-mono text-slate-400 font-bold opacity-50">#{{ $index + 1 }}</span>
                                    </div>
                                    <div class="md:col-span-5">
                                        <label class="block text-[10px] font-semibold text-slate-400 mb-1 uppercase">Account</label>
                                        <select wire:model="items.{{ $index }}.account_id" 
                                                class="block w-full rounded-lg border-slate-200 text-sm focus:border-cyan-500 focus:ring-cyan-500">
                                            <option value="">Select Account</option>
                                            @foreach($accounts as $account)
                                                <option value="{{ $account->id }}">{{ $account->code }} — {{ $account->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-[10px] font-semibold text-slate-400 mb-1 uppercase">Debit</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                                <span class="text-slate-400 text-xs">$</span>
                                            </div>
                                            <input type="number" step="0.01" wire:model.defer="items.{{ $index }}.debit" placeholder="0.00"
                                                   class="pl-6 block w-full rounded-lg border-slate-200 text-sm focus:border-cyan-500 focus:ring-cyan-500 text-right font-mono">
                                        </div>
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-[10px] font-semibold text-slate-400 mb-1 uppercase">Credit</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                                                <span class="text-slate-400 text-xs">$</span>
                                            </div>
                                            <input type="number" step="0.01" wire:model.defer="items.{{ $index }}.credit" placeholder="0.00"
                                                   class="pl-6 block w-full rounded-lg border-slate-200 text-sm focus:border-cyan-500 focus:ring-cyan-500 text-right font-mono">
                                        </div>
                                    </div>
                                    
                                    @if(count($items) > 2)
                                        <button type="button" wire:click="removeRow({{ $index }})" 
                                                class="absolute -right-2 -top-2 bg-white text-rose-400 hover:text-rose-600 hover:bg-rose-50 rounded-full p-0.5 shadow-sm border border-slate-200 opacity-0 group-hover:opacity-100 transition-all" title="Remove row">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                        <button wire:click="submit" 
                                class="px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-xl shadow-lg shadow-cyan-500/30 transition-all duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Save Journal Entry
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/30">
                    <h3 class="text-sm font-bold text-slate-800">Recent Activity</h3>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($ledger as $entry)
                        <div class="p-4 hover:bg-slate-50 transition-colors">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-sm font-medium text-slate-800">{{ $entry->description }}</p>
                                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        {{ $entry->created_at->format('M d, H:i') }}
                                    </p>
                                </div>
                                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">
                                    #{{ $entry->id }}
                                </span>
                            </div>
                            <div class="mt-2 text-xs text-cyan-600 font-medium">
                                {{ $entry->items_count }} items recorded
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-sm text-slate-400">No recent entries.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            
            <div class="bg-indigo-900 rounded-2xl shadow-lg p-5 text-white bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
                <h4 class="font-bold text-sm mb-2 text-indigo-100">Pro Tip</h4>
                <p class="text-xs text-indigo-200 leading-relaxed">
                    Ensure total debits equal total credits before saving. Unbalanced entries cannot be posted to the general ledger.
                </p>
            </div>
        </div>
    </div>
</div>
