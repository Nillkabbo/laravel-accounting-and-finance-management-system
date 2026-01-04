<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 h-full">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-bold text-slate-800 tracking-tight">Recent Activities</h3>
        <span class="px-2 py-1 bg-slate-50 text-slate-500 text-xs font-semibold rounded border border-slate-100 uppercase tracking-wide">Audit Log</span>
    </div>
    
    <div class="relative pl-2">
        <!-- Connecting Line -->
        <div class="absolute left-2 top-2 bottom-4 w-0.5 bg-slate-100"></div>

        <div class="space-y-6">
            @forelse ($activities as $activity)
                <div class="relative flex gap-4">
                    <!-- Timeline Dot -->
                    <div class="mt-1.5 relative flex-none">
                        <div class="h-4 w-4 rounded-full bg-white border-2 border-indigo-500 shadow-sm z-10 relative"></div>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start">
                            <p class="text-sm font-semibold text-slate-800 truncate">
                                {{ $activity->user?->name ?? 'System' }}
                            </p>
                            <span class="text-xs text-slate-400 whitespace-nowrap">{{ $activity->created_at->diffForHumans(null, true) }}</span>
                        </div>
                        <p class="text-xs text-indigo-600 font-mono mt-0.5">{{ $activity->action }}</p>
                        <p class="text-sm text-slate-500 mt-1 leading-relaxed line-clamp-2">
                            {!! data_get($activity->meta, 'description') !!}
                        </p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-[10px] px-1.5 py-0.5 bg-slate-50 text-slate-400 border border-slate-100 rounded">
                                {{ $activity->ip_address }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex flex-col items-center justify-center py-8 text-center">
                    <div class="p-3 bg-slate-50 rounded-full text-slate-300 mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-sm text-slate-500">No recent actions recorded.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
