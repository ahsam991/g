<x-layouts.crm title="New invoice">
    <x-page-header title="New invoice" />

    @php($oldItems = old('items', [['description' => '', 'quantity' => 1, 'unit_price' => '']]))
    <form method="POST" action="{{ route('finance.invoices.store') }}" class="apple-card mx-auto max-w-3xl space-y-5 p-6"
          x-data="{ items: @js(array_values($oldItems)), total() { return this.items.reduce((s, i) => s + (parseFloat(i.quantity) || 0) * (parseFloat(i.unit_price) || 0), 0).toFixed(2) } }">
        @csrf
        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-input-label for="candidate_id" value="Student *" class="text-xs font-semibold text-slate-700" />
                <select id="candidate_id" name="candidate_id" required class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    <option value="">Select a student</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}" @selected(old('candidate_id', $selectedStudent) == $student->id)>{{ $student->uid }} · {{ $student->first_name }} {{ $student->last_name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('candidate_id')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="issue_date" value="Issue date *" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="issue_date" name="issue_date" type="date" class="mt-1.5 block w-full text-sm" :value="old('issue_date', now()->toDateString())" required />
            </div>
            <div>
                <x-input-label for="due_date" value="Due date" class="text-xs font-semibold text-slate-700" />
                <x-text-input id="due_date" name="due_date" type="date" class="mt-1.5 block w-full text-sm" :value="old('due_date')" />
                <x-input-error :messages="$errors->get('due_date')" class="mt-1" />
            </div>
            <div>
                <x-input-label for="currency" value="Currency *" class="text-xs font-semibold text-slate-700" />
                <select id="currency" name="currency" class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                    @foreach(['GBP', 'BDT', 'USD', 'EUR'] as $currency)
                        <option value="{{ $currency }}" @selected(old('currency', 'GBP') === $currency)>{{ $currency }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <fieldset>
            <legend class="text-sm font-semibold text-slate-900">Lines</legend>
            <x-input-error :messages="$errors->get('items')" class="mt-1" />
            <template x-for="(item, index) in items" :key="index">
                <div class="mt-3 grid grid-cols-12 gap-2">
                    <input :name="`items[${index}][description]`" x-model="item.description" placeholder="Description" aria-label="Description" class="col-span-12 rounded-lg border border-slate-200 px-3 py-2 text-sm sm:col-span-6">
                    <input :name="`items[${index}][quantity]`" x-model="item.quantity" type="number" step="0.01" min="0.01" aria-label="Quantity" class="col-span-4 rounded-lg border border-slate-200 px-3 py-2 text-sm sm:col-span-2">
                    <input :name="`items[${index}][unit_price]`" x-model="item.unit_price" type="number" step="0.01" min="0" placeholder="Unit price" aria-label="Unit price" class="col-span-6 rounded-lg border border-slate-200 px-3 py-2 text-sm sm:col-span-3">
                    <button type="button" @click="items.splice(index, 1)" x-show="items.length > 1" class="col-span-2 min-h-[44px] text-xs font-semibold text-red-700 sm:col-span-1" aria-label="Remove line">Remove</button>
                </div>
            </template>
            <button type="button" @click="items.push({ description: '', quantity: 1, unit_price: '' })" class="mt-3 min-h-[44px] rounded-xl border border-slate-200 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">Add line</button>
        </fieldset>

        <p class="text-right text-sm font-semibold text-slate-900">Total: <span x-text="total()"></span></p>

        <div>
            <x-input-label for="notes" value="Notes on the invoice" class="text-xs font-semibold text-slate-700" />
            <textarea id="notes" name="notes" rows="2" maxlength="1000" class="mt-1.5 block w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">{{ old('notes') }}</textarea>
        </div>
        <div class="flex justify-end gap-3">
            <a href="{{ route('finance.invoices.index') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</a>
            <x-primary-button>Create invoice</x-primary-button>
        </div>
    </form>
</x-layouts.crm>
