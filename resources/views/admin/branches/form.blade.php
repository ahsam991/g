<x-layouts.crm :title="$branch->exists ? 'Edit Office: ' . $branch->name : 'Add Branch Office'">
    <div class="mb-4">
        <a href="{{ route('admin.branches.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Offices</span>
        </a>
    </div>

    <x-page-header :title="$branch->exists ? 'Edit: ' . $branch->name : 'Add Branch Office'" subtitle="Define regional office locations for consultant assignment." />

    <form method="POST"
          action="{{ $branch->exists ? route('admin.branches.update', $branch) : route('admin.branches.store') }}"
          class="apple-card max-w-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @if($branch->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach([
                'name' => 'Office Name *',
                'code' => 'Short Code (e.g. LON, DHK) *',
                'city' => 'City Location',
                'country' => 'Country',
                'phone' => 'Contact Telephone',
                'email' => 'Branch Email',
            ] as $field => $label)
                <div>
                    <x-input-label :for="$field" :value="$label" class="text-xs font-semibold text-slate-700" />
                    <x-text-input :id="$field" :name="$field" class="mt-1.5 block w-full text-xs font-medium"
                                  :value="old($field, $branch->{$field})" />
                    <x-input-error :messages="$errors->get($field)" class="mt-1" />
                </div>
            @endforeach
        </div>

        <div>
            <x-input-label for="address" value="Street Address" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="address" name="address" class="mt-1.5 block w-full text-xs font-medium" :value="old('address', $branch->address)" />
        </div>

        <label class="apple-press flex items-center gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/50 p-3 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $branch->exists ? $branch->is_active : true))
                   class="rounded border-slate-300 text-blue focus:ring-blue/30 h-4 w-4" />
            <span class="text-xs font-semibold text-slate-800">Operational Active Office</span>
        </label>

        <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
            <x-primary-button>{{ $branch->exists ? 'Save Office Details' : 'Create Branch Office' }}</x-primary-button>
            <x-secondary-button :href="route('admin.branches.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
