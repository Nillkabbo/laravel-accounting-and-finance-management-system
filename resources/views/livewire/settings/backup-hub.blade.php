<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Backups & restores</h3>
                <p class="text-sm text-gray-500">Manual backups and restores run through the queue with maintenance mode on.</p>
            </div>
            <button
                wire:click="createBackup"
                wire:loading.attr="disabled"
                class="px-4 py-2 rounded-md text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-300"
            >
                {{ $creating ? 'Creating…' : 'Create backup' }}
            </button>
        </div>
        <div class="mt-3 text-sm">
            <p class="text-yellow-600 font-semibold">Warning:</p>
            <p class="text-gray-500">Restores briefly enable maintenance mode (`artisan down`) while the dump is reapplied.</p>
        </div>
        @if($statusMessage)
            <div class="mt-3 text-sm text-white bg-gray-800 rounded-md px-3 py-2">
                {{ $statusMessage }}
            </div>
        @endif
        @unless($backupsExist)
            <div class="mt-3 text-sm text-yellow-700 bg-yellow-50 rounded-md px-3 py-2 border border-yellow-200">
                The backups table is not available yet. Run the relevant migrations before creating backups or restores.
            </div>
        @endunless
    </div>

    <div class="bg-white shadow-sm rounded-lg border border-gray-100">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
            <div>
                <h4 class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Recent backups</h4>
                <p class="text-xs text-gray-500">Manual and scheduled records · {{ $backups->total() }} entries</p>
            </div>
            <span class="text-xs text-gray-400">Updated {{ $backups->first()?->created_at?->diffForHumans() ?? 'n/a' }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 text-left">File</th>
                        <th class="px-4 py-3 text-left">Type</th>
                        <th class="px-4 py-3 text-left">Size</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Created</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-900">{{ $backup->file_name }}</p>
                                <p class="text-xs text-gray-400">{{ $backup->file_path }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <span class="text-xs uppercase tracking-wide text-gray-500">{{ $backup->type }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $backup->file_size ? number_format($backup->file_size / 1024, 2) . ' KB' : 'n/a' }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2 py-1 text-xs font-semibold rounded-full {{ $backup->status === \App\Models\Backup::STATUS_COMPLETED ? 'bg-emerald-50 text-emerald-700' : ($backup->status === \App\Models\Backup::STATUS_FAILED ? 'bg-red-50 text-red-600' : 'bg-yellow-50 text-yellow-700') }}">
                                    {{ ucfirst($backup->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $backup->created_at->format('Y-m-d H:i') }}
                                <p class="text-xs text-gray-400">{{ $backup->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm space-y-2">
                                <div class="flex flex-col">
                                    @if($backup->status === \App\Models\Backup::STATUS_COMPLETED)
                                        <a href="{{ Storage::url($backup->file_path) }}" target="_blank" class="text-indigo-600 hover:underline">Download</a>
                                    @endif
                                    <button
                                        wire:click="confirmRestore({{ $backup->id }})"
                                        class="text-red-600 hover:underline text-left"
                                    >
                                        Request restore
                                    </button>
                                    @if($restoreId === $backup->id)
                                        <div class="mt-1">
                                            <button
                                                wire:click="performRestore"
                                                wire:loading.attr="disabled"
                                                class="text-sm font-medium text-white bg-red-600 px-3 py-1 rounded-md hover:bg-red-700 disabled:bg-red-300"
                                            >
                                                {{ $restoring ? 'Restoring…' : 'Confirm restore' }}
                                            </button>
                                            <button wire:click="$set('restoreId', null)" class="ml-2 text-sm text-gray-500 hover:underline">
                                                Cancel
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                No backups recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $backups->links() }}
        </div>
    </div>
</div>
