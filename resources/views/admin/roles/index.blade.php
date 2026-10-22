<x-layouts.crm title="Roles & Permissions">
    <x-page-header title="Roles & Permissions" subtitle="Control permission matrices and access authorization across CRM modules." />

    <div class="grid gap-6 sm:grid-cols-3">
        @foreach($roles as $role)
            <div class="apple-card apple-card-hover p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="grid h-10 w-10 place-items-center rounded-xl {{ $role->slug === 'admin' ? 'bg-navy text-white shadow-sm' : 'bg-blue/10 text-blue ring-1 ring-blue/20' }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                            </div>
                            <div>
                                <h3 class="apple-heading text-lg font-bold text-slate-900">{{ $role->name }}</h3>
                                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600 tabular-nums">
                                    {{ $role->users_count }} {{ Str::plural('member', $role->users_count) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <p class="mt-3 text-xs font-medium text-slate-500 leading-relaxed">{{ $role->description ?? 'Role for system access.' }}</p>

                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-500">Granted Capabilities</span>
                            <span class="text-slate-800 font-mono">{{ $role->slug === 'admin' ? 'All' : $role->permissions->count() }} / {{ count(\App\Support\Permissions::all()) }}</span>
                        </div>
                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-blue transition-all duration-300"
                                 style="width: {{ $role->slug === 'admin' ? 100 : round(($role->permissions->count() / count(\App\Support\Permissions::all())) * 100) }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    @if($role->slug !== \App\Models\Role::ADMIN)
                        <x-secondary-button :href="route('admin.roles.edit', $role)" class="w-full">
                            <span>Configure Permissions</span>
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                        </x-secondary-button>
                    @else
                        <div class="rounded-xl bg-slate-50 p-2.5 text-center text-[11px] font-semibold text-slate-400">
                            Root Administrator &bull; Immutable Full Access
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.crm>
