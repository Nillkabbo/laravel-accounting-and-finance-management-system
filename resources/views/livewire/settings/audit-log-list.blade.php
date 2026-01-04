@php use Illuminate\Support\Str; @endphp

<div class="space-y-6">
    <!-- Filters Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800 tracking-tight">Audit & Login History</h2>
                <p class="text-xs text-slate-500 mt-1">Track system actions, security events, and data changes.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <div class="grid grid-cols-2 gap-3 sm:flex sm:gap-3">
                    <input type="search" wire:model.debounce.400ms="search" placeholder="Search user..." 
                           class="block w-full sm:w-48 rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 text-sm">
                    
                    <input type="text" wire:model="actionFilter" placeholder="Filter action..." 
                           class="block w-full sm:w-48 rounded-xl border-slate-200 bg-slate-50/50 text-slate-700 focus:border-indigo-500 focus:ring-indigo-500 focus:bg-white transition-all duration-200 text-sm">
                </div>
                
                <button wire:click="$set('search', null); $set('actionFilter', null)" 
                        class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 bg-slate-100/50 border border-slate-200 hover:bg-white hover:shadow-sm transition-all uppercase tracking-wide">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50/80">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Timestamp</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">User</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Event</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Context</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Metadata</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-400 uppercase tracking-wider">Origin</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm font-semibold text-slate-700 font-mono">{{ $log->created_at->format('Y-m-d H:i:s') }}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">{{ $log->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-8 w-8 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 text-xs font-bold">
                                        {{ substr($log->user->name ?? 'S', 0, 1) }}
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-slate-900">{{ $log->user->name ?? 'System' }}</p>
                                        <p class="text-xs text-slate-400">{{ $log->user->email ?? 'Automated' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 uppercase tracking-wide">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-sm text-slate-700 font-medium">{{ class_basename($log->model_type ?? '') }}</p>
                                <p class="text-xs text-slate-400 font-mono">ID: {{ $log->model_id ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-xs font-mono text-slate-500 overflow-hidden max-w-xs">
                                <div class="bg-slate-50 rounded border border-slate-100 p-2 overflow-x-auto max-h-20 scrollbar-thin scrollbar-thumb-slate-200">
                                    {{ json_encode($log->meta ?? [], JSON_UNESCAPED_SLASHES) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <p class="text-xs font-bold text-slate-600">{{ $log->ip_address ?? '—' }}</p>
                                <p class="text-[10px] text-slate-400 truncate w-32" title="{{ $log->user_agent }}">{{ Str::limit($log->user_agent, 20) }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center">
                                    <svg class="h-10 w-10 text-slate-200 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                                    <span class="font-medium">No activity records found</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $logs->links() }}
        </div>
    </div>
</div>
