<div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4 space-y-3">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900">Recent activities</h3>
        <span class="text-xs text-gray-500 uppercase tracking-wide">Audit</span>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse ($activities as $activity)
            <div class="py-2 flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-gray-800">
                        {{ $activity->user?->name ?? 'System' }}
                        <span class="text-xs text-gray-500 ml-2">{{ $activity->created_at->diffForHumans() }}</span>
                    </p>
                    <p class="text-xs text-indigo-600 font-mono">{{ $activity->action }}</p>
                    <p class="text-sm text-gray-500">{{ data_get($activity->meta, 'description') }}</p>
                </div>
                <div class="text-xs text-gray-400">{{ $activity->ip_address }}</div>
            </div>
        @empty
            <p class="text-sm text-gray-500">No recent actions.</p>
        @endforelse
    </div>
</div>
