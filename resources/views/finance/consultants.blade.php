<x-layouts.crm title="Consultant pay">
    <x-page-header title="Consultant pay" subtitle="Commission rate and monthly base salary. A new rate applies to future commissions only." />

    @if($consultants->isEmpty())
        <x-empty-state title="No consultants" description="Add consultants under Users first." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($consultants as $consultant)
                    <li class="p-4">
                        <form method="POST" action="{{ route('finance.consultants.update', $consultant) }}" class="grid items-end gap-3 sm:grid-cols-[1fr_auto_auto_auto]">
                            @csrf @method('PUT')
                            <div class="min-w-0 text-sm">
                                <p class="font-semibold text-slate-900">{{ $consultant->name }}</p>
                                <p class="break-words text-xs text-slate-600">{{ $consultant->email }}</p>
                            </div>
                            <label class="text-xs font-semibold text-slate-700">Commission %
                                <input name="commission_rate" type="number" step="0.01" min="0" max="100" value="{{ $consultant->commission_rate }}" required class="mt-1 block w-28 rounded-lg border border-slate-200 px-2 py-2 text-sm">
                            </label>
                            <label class="text-xs font-semibold text-slate-700">Base salary / month
                                <input name="base_salary" type="number" step="0.01" min="0" value="{{ $consultant->base_salary }}" class="mt-1 block w-36 rounded-lg border border-slate-200 px-2 py-2 text-sm">
                            </label>
                            <button type="submit" class="min-h-[44px] rounded-xl bg-blue px-4 text-xs font-semibold text-white">Save</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-layouts.crm>
