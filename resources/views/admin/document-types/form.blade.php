<x-layouts.crm :title="$type->exists ? 'Edit document field' : 'New document field'">
    <x-page-header :title="$type->exists ? 'Edit document field' : 'New document field'" subtitle="The field name is set once, when the field is created. It cannot change after files are uploaded." />

    <form method="POST" class="apple-card mx-auto max-w-2xl space-y-5 p-6"
          action="{{ $type->exists ? route('admin.document-types.update', $type) : route('admin.document-types.store') }}">
        @csrf
        @if($type->exists) @method('PUT') @endif

        <div>
            <x-input-label for="name" value="Name *" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full text-xs" :value="old('name', $type->name)" required maxlength="120" />
            @if($type->exists)<p class="mt-1 text-[11px] text-slate-500">File name in use: <span class="font-mono">{{ $type->fieldName() }}</span></p>@endif
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="description" value="Help text for students" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="description" name="description" type="text" class="mt-1.5 block w-full text-xs" :value="old('description', $type->description)" maxlength="255" />
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="applies_to" value="Applies to *" class="text-xs font-semibold text-slate-700" />
                <select id="applies_to" name="applies_to" class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs">
                    @foreach(['both' => 'Everyone', 'home' => 'Home students only', 'international' => 'International students only'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('applies_to', $type->applies_to) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('applies_to')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="max_size_kb" value="Maximum file size (KB) *" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="max_size_kb" name="max_size_kb" type="number" min="100" max="20480" class="mt-1.5 block w-full text-xs" :value="old('max_size_kb', $type->max_size_kb)" required />
                <x-input-error :messages="$errors->get('max_size_kb')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="allowed_mimes" value="Accepted file types" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="allowed_mimes" name="allowed_mimes" type="text" class="mt-1.5 block w-full text-xs" :value="old('allowed_mimes', $type->allowed_mimes)" placeholder="pdf, jpg, png (blank = any allowed type)" maxlength="120" />
                <x-input-error :messages="$errors->get('allowed_mimes')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="sort_order" value="Order *" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="sort_order" name="sort_order" type="number" min="0" max="999" class="mt-1.5 block w-full text-xs" :value="old('sort_order', $type->sort_order ?? 100)" required />
                <x-input-error :messages="$errors->get('sort_order')" class="mt-1" />
            </div>
        </div>

        <div class="flex flex-wrap gap-5 text-xs font-semibold text-slate-700">
            <label class="inline-flex min-h-[44px] items-center gap-2"><input type="checkbox" name="is_required" value="1" class="rounded text-blue" @checked(old('is_required', $type->is_required))> Required</label>
            <label class="inline-flex min-h-[44px] items-center gap-2"><input type="checkbox" name="has_expiry" value="1" class="rounded text-blue" @checked(old('has_expiry', $type->has_expiry))> Has an expiry date</label>
            <label class="inline-flex min-h-[44px] items-center gap-2"><input type="checkbox" name="active" value="1" class="rounded text-blue" @checked(old('active', $type->active))> Active</label>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.document-types.index') }}" class="inline-flex min-h-[44px] items-center text-xs font-semibold text-slate-500 hover:text-slate-800">Cancel</a>
            <x-primary-button>{{ $type->exists ? 'Save changes' : 'Add field' }}</x-primary-button>
        </div>
    </form>
</x-layouts.crm>
