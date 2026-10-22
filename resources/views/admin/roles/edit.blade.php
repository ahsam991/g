<x-layouts.crm title="Configure Role Permissions">
    <div class="mb-4">
        <a href="{{ route('admin.roles.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Roles</span>
        </a>
    </div>

    <x-page-header :title="'Permissions: ' . $role->name" subtitle="Configure granular capability gates and security access controls." />

    <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="space-y-6 max-w-4xl">
        @csrf
        @method('PUT')

        <x-input-error :messages="$errors->get('permissions')" />

        @foreach($catalogue as $group => $permissions)
            <div class="apple-card p-6">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-3 mb-4">
                    <span class="rounded-lg bg-blue/10 px-2 py-0.5 text-xs font-bold text-blue uppercase tracking-wider">{{ $group }}</span>
                    <h3 class="apple-subheading text-sm font-bold text-slate-900">{{ ucfirst($group) }} Capabilities</h3>
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($permissions as $slug => $label)
                        <label class="apple-press flex items-start gap-3 rounded-xl border border-slate-200/70 bg-white/70 p-3 hover:bg-slate-50/80 cursor-pointer transition-colors">
                            <input type="checkbox" name="permissions[]" value="{{ $slug }}"
                                   @checked(in_array($slug, old('permissions', $held), true))
                                   class="mt-0.5 rounded border-slate-300 text-blue focus:ring-blue/30 h-4 w-4" />
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-slate-800 block">{{ $label }}</span>
                                <span class="font-mono text-[10px] text-slate-400 block mt-0.5">{{ $slug }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex items-center gap-3 pt-2">
            <x-primary-button>Update Role Permissions</x-primary-button>
            <x-secondary-button :href="route('admin.roles.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
