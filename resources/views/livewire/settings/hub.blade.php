<div class="space-y-6">
    <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
        <h3 class="text-lg font-semibold text-gray-900">System settings hub</h3>
        <p class="text-sm text-gray-500">Central view for company, currency, tax, financial year, and system configuration.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('settings.audit.logs') }}" class="px-3 py-2 rounded-md text-sm font-medium text-indigo-700 bg-indigo-50 border border-indigo-200 hover:bg-indigo-100">
                Audit logs
            </a>
            <a href="{{ route('settings.backups') }}" class="px-3 py-2 rounded-md text-sm font-medium text-red-700 bg-red-50 border border-red-200 hover:bg-red-100">
                Backups
            </a>
        </div>
    </div>

    <div class="space-y-4">
        @foreach(['companyProfiles' => 'Companies', 'currencies' => 'Currencies', 'taxConfigs' => 'Tax Configurations', 'financialYears' => 'Financial Years', 'systemSettings' => 'System Settings'] as $key => $title)
            <div class="bg-white shadow-sm rounded-lg border border-gray-100 p-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-700 uppercase tracking-wide">{{ $title }}</h4>
                    <span class="text-xs text-gray-500">{{ ${$key}->count() }} records</span>
                </div>
                @if(${$key}->isEmpty())
                    <p class="text-sm text-gray-500 mt-2">No data available yet.</p>
                @else
                    <div class="mt-3 grid gap-3 md:grid-cols-2">
                        @foreach(${$key} as $record)
                            <div class="rounded-lg border border-gray-200 p-3 shadow-sm">
                                <p class="text-sm font-semibold text-gray-900">
                                    @switch($key)
                                        @case('companyProfiles')
                                            {{ $record->name }}
                                        @break
                                        @case('currencies')
                                            {{ $record->code }} — {{ $record->name }}
                                        @break
                                        @case('taxConfigs')
                                            {{ $record->name }}
                                        @break
                                        @case('financialYears')
                                            {{ $record->start_date }} → {{ $record->end_date }}
                                        @break
                                        @case('systemSettings')
                                            {{ $record->key }}
                                        @break
                                    @endswitch
                                </p>
                                <p class="text-xs text-gray-500">
                                    @switch($key)
                                        @case('companyProfiles')
                                            {{ $record->address }}
                                        @break
                                        @case('currencies')
                                            {{ $record->symbol }} · Rate {{ $record->exchange_rate }}
                                        @break
                                        @case('taxConfigs')
                                            Rate {{ $record->rate }}% ({{ $record->type }})
                                        @break
                                        @case('financialYears')
                                            Status: {{ $record->is_active ? 'Active' : 'Inactive' }}
                                        @break
                                        @case('systemSettings')
                                            {{ $record->value }}
                                        @break
                                    @endswitch
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
