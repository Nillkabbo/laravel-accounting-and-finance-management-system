<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-800 tracking-tight">System Configuration</h2>
                <p class="text-sm text-slate-500 mt-1">Manage global preferences, records, and system health.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('settings.audit.logs') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-indigo-700 bg-indigo-50 border border-indigo-100 hover:bg-indigo-100 transition-colors uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    Audit Logs
                </a>
                <a href="{{ route('settings.backups') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 border border-rose-100 hover:bg-rose-100 transition-colors uppercase tracking-wide flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                    Backups
                </a>
            </div>
        </div>
    </div>

    <!-- Settings Grid -->
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @php
            $sections = [
                'departments' => [
                    'title' => 'Departments', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>',
                    'color' => 'bg-indigo-50 text-indigo-600',
                    'route' => 'settings.departments'
                ],
                'employees' => [
                    'title' => 'Employees', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>',
                    'color' => 'bg-blue-50 text-blue-600',
                    'route' => 'settings.employees'
                ],
                'categories' => [
                    'title' => 'Categories & Sources', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>',
                    'color' => 'bg-pink-50 text-pink-600',
                    'route' => 'settings.categories'
                ],
                'companyProfiles' => [
                    'title' => 'Companies', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>',
                    'color' => 'bg-blue-50 text-blue-600'
                ],
                'currencies' => [
                    'title' => 'Currencies', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
                    'color' => 'bg-emerald-50 text-emerald-600'
                ],
                'taxConfigs' => [
                    'title' => 'Tax Rules', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z"></path>',
                    'color' => 'bg-amber-50 text-amber-600'
                ],
                'financialYears' => [
                    'title' => 'Fiscal Years', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>',
                    'color' => 'bg-violet-50 text-violet-600'
                ],
                'systemSettings' => [
                    'title' => 'Advanced config', 
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>',
                    'color' => 'bg-slate-100 text-slate-600'
                ]
            ];
        @endphp

        @foreach($sections as $key => $meta)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden flex flex-col h-full">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/30">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg {{ $meta['color'] }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $meta['icon'] !!}</svg>
                        </div>
                        @if(isset($meta['route']))
                            <a href="{{ route($meta['route']) }}" class="font-bold text-slate-800 hover:text-indigo-600 hover:underline">{{ $meta['title'] }}</a>
                        @else
                            <h3 class="font-bold text-slate-800">{{ $meta['title'] }}</h3>
                        @endif
                    </div>
                    <span class="text-xs font-semibold text-slate-400 bg-white px-2 py-1 rounded border border-slate-200">{{ ${$key}->count() }}</span>
                </div>
                
                <div class="p-4 flex-1 bg-white">
                    @if(${$key}->isEmpty())
                        <div class="h-full flex items-center justify-center text-slate-400 text-sm italic min-h-[100px]">
                            No records found
                        </div>
                    @else
                        <div class="divide-y divide-slate-100 space-y-3">
                            @foreach(${$key}->take(5) as $record)
                                <div class="pt-3 first:pt-0">
                                    <p class="text-sm font-semibold text-slate-700 truncate">
                                        @switch($key)
                                            @case('companyProfiles') {{ $record->name }} @break
                                            @case('currencies') {{ $record->code }} — {{ $record->name }} @break
                                            @case('taxConfigs') {{ $record->name }} @break
                                            @case('financialYears') {{ $record->start_date }} → {{ $record->end_date }} @break
                                            @case('systemSettings') {{ $record->key }} @break
                                            @case('categories') {{ $record->name }} @break
                                        @endswitch
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5 truncate">
                                        @switch($key)
                                            @case('companyProfiles') {{ $record->address }} @break
                                            @case('currencies') {{ $record->symbol }} · Rate {{ $record->exchange_rate }} @break
                                            @case('taxConfigs') Rate {{ $record->rate }}% ({{ $record->type }}) @break
                                            @case('financialYears') <span class="{{ $record->is_active ? 'text-emerald-600 font-bold' : '' }}">Status: {{ $record->is_active ? 'Active' : 'Inactive' }}</span> @break
                                            @case('systemSettings') {{ $record->value }} @break
                                            @case('categories') {{ $record->contact_info ?? ($record->description ?? 'Category') }} @break
                                        @endswitch
                                    </p>
                                </div>
                            @endforeach
                            @if(${$key}->count() > 5)
                                <div class="pt-3 text-center">
                                    <span class="text-xs text-indigo-600 font-medium hover:underline cursor-pointer">View all {{ ${$key}->count() }} records</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
