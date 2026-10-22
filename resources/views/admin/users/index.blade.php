<x-layouts.crm title="Users">
    <x-page-header title="Users" subtitle="Staff and administrators who can access CRM management.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.users.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM4 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 10.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/></svg>
                <span>Add User</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    <x-data-table :rows="$users" placeholder="Search staff by name or email address...">
        <x-slot:filters>
            <select name="role" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                    <option value="{{ $role->slug }}" @selected(request('role') === $role->slug)>{{ $role->name }}</option>
                @endforeach
            </select>
        </x-slot:filters>

        <x-slot:head>
            <th class="px-4 py-3.5">Staff Member</th>
            <th class="px-4 py-3.5">Role</th>
            <th class="px-4 py-3.5">Assigned Branch</th>
            <th class="px-4 py-3.5">Status</th>
            <th class="px-4 py-3.5">Last Sign-in</th>
            <th class="px-4 py-3.5 text-right">Actions</th>
        </x-slot:head>

        <x-slot:body>
            @forelse($users as $user)
                <tr class="group hover:bg-slate-50/70 transition-colors">
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-slate-100 font-bold text-xs text-slate-700 ring-1 ring-slate-200/60">
                                {{ Str::upper(Str::substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-900 group-hover:text-blue transition-colors">{{ $user->name }}</p>
                                <p class="text-[11px] text-slate-400 font-mono">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3.5">
                        <span class="rounded-md bg-blue/10 px-2.5 py-1 text-[11px] font-semibold text-blue">
                            {{ $user->role?->name ?? '—' }}
                        </span>
                    </td>
                    <td class="px-4 py-3.5 text-slate-700 font-medium">{{ $user->branch?->name ?? '—' }}</td>
                    <td class="px-4 py-3.5"><x-status-badge :status="$user->status" /></td>
                    <td class="px-4 py-3.5 text-slate-500 font-medium">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                    <td class="px-4 py-3.5 text-right">
                        <a href="{{ route('admin.users.edit', $user) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">
                            <span>Edit</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-0">
                        <x-empty-state title="No users found" message="Try searching for a different keyword or create an administrator account." />
                    </td>
                </tr>
            @endforelse
        </x-slot:body>
    </x-data-table>
</x-layouts.crm>
