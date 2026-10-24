<x-layouts.crm :title="$scholarship->exists ? 'Edit scholarship' : 'New scholarship'">
    <x-page-header :title="$scholarship->exists ? 'Edit scholarship' : 'New scholarship'" />

    <form method="POST" class="apple-card mx-auto max-w-2xl space-y-5 p-6"
          action="{{ $scholarship->exists ? route('admin.scholarships.update', $scholarship) : route('admin.scholarships.store') }}">
        @csrf
        @if($scholarship->exists) @method('PUT') @endif

        <div>
            <x-input-label for="university_id" value="University *" class="text-xs font-semibold text-slate-700" />
            <select id="university_id" name="university_id" required class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                <option value="">Select university</option>
                @foreach($universities as $uni)
                    <option value="{{ $uni->id }}" @selected(old('university_id', $scholarship->university_id) == $uni->id)>{{ $uni->name }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('university_id')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="name" value="Name *" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full text-sm" :value="old('name', $scholarship->name)" required maxlength="200" />
            <x-input-error :messages="$errors->get('name')" class="mt-1" />
        </div>
        <div>
            <x-input-label for="amount" value="Amount" class="text-xs font-semibold text-slate-700" />
            <x-text-input id="amount" name="amount" type="text" class="mt-1.5 block w-full text-sm" :value="old('amount', $scholarship->amount)" maxlength="100" placeholder="e.g. £3,000 or 20% off tuition" />
        </div>
        <div>
            <x-input-label for="description" value="Description" class="text-xs font-semibold text-slate-700" />
            <textarea id="description" name="description" rows="4" class="mt-1.5 block w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('description', $scholarship->description) }}</textarea>
        </div>
        <label class="inline-flex min-h-[44px] items-center gap-2 text-sm font-semibold text-slate-700">
            <input type="checkbox" name="active" value="1" class="rounded text-blue" @checked(old('active', $scholarship->active))> Active
        </label>
        <div class="flex justify-end gap-3">
            <a href="{{ route('admin.scholarships.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-slate-500 hover:text-slate-800">Cancel</a>
            <x-primary-button>{{ $scholarship->exists ? 'Save changes' : 'Add scholarship' }}</x-primary-button>
        </div>
    </form>
</x-layouts.crm>
