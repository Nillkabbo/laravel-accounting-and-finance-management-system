@php use Illuminate\Support\Str; @endphp

<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Audit & login history</h3>
                <p class="text-sm text-gray-500">Track actions, affected models, and originating IPs.</p>
            </div>
            <span class="text-xs text-gray-400">Livewire table · {{ $logs->total() }} records</span>
        </div>
        <div class="mt-4 grid gap-3 grid-cols-1 sm:grid-cols-3">
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Search user</span>
                <input type="search" wire:model.debounce.400ms="search" placeholder="User name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <label class="block">
                <span class="text-xs font-semibold text-gray-500">Action contains</span>
                <input type="text" wire:model="actionFilter" placeholder="e.g., login" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            </label>
            <div class="flex items-end">
                <button wire:click="$set('search', null); $set('actionFilter', null)" class="px-3 py-2 rounded-md text-sm font-medium text-gray-600 bg-gray-100 border border-gray-200 hover:bg-gray-200">
                    Reset filters
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Time</th>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Action</th>
                        <th class="px-4 py-3 text-left">Model</th>
                        <th class="px-4 py-3 text-left">Meta</th>
                        <th class="px-4 py-3 text-left">Origin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-900">{{ $log->created_at->format('Y-m-d H:i:s') }}</p>
                                <p class="text-xs text-gray-400">{{ $log->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-4 py-3">
                                {{ $log->user->name ?? 'System' }}
                                <p class="text-xs text-gray-400">{{ $log->user->email ?? 'n/a' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ class_basename($log->model_type ?? '') }}
                                <p class="text-xs text-gray-400">ID: {{ $log->model_id ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">
                                <pre class="whitespace-pre-line">{{ json_encode($log->meta ?? [], JSON_PRETTY_PRINT) }}</pre>
                            </td>
                            <td class="px-4 py-3">
                                <p class="text-sm text-gray-700">{{ $log->ip_address ?? 'n/a' }}</p>
                                <p class="text-xs text-gray-400">{{ Str::limit($log->user_agent, 40) }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No audit records yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4 text-xs text-gray-500">
        Keeping a live audit roster helps spot suspicious access and document compliance-driven changes.
    </div>
</div>
