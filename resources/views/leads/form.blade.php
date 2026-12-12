<x-layouts.crm :title="$lead->exists ? 'Edit: ' . $lead->uid : 'Register Lead'">
    <div class="mb-4">
        <a href="{{ $lead->exists ? route('leads.show', $lead) : route('leads.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to {{ $lead->exists ? 'Lead Details' : 'Leads' }}</span>
        </a>
    </div>

    <x-page-header :title="$lead->exists ? 'Edit Lead: ' . $lead->uid : 'Capture New Lead'"
                   subtitle="Record an enquiry from a walk-in, a call or a campaign." />

    <form method="POST" action="{{ $lead->exists ? route('leads.update', $lead) : route('leads.store') }}"
          class="apple-card max-w-3xl p-6 sm:p-8 space-y-6">
        @csrf
        @if($lead->exists) @method('PUT') @endif

        <div>
            <h3 class="apple-subheading text-sm font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Contact & Identity</h3>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="first_name" value="First name *" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="first_name" name="first_name" class="mt-1.5 block w-full text-xs font-medium" :value="old('first_name', $lead->first_name)" required />
                    <x-input-error :messages="$errors->get('first_name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="last_name" value="Last name" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="last_name" name="last_name" class="mt-1.5 block w-full text-xs font-medium" :value="old('last_name', $lead->last_name)" />
                    <x-input-error :messages="$errors->get('last_name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="email" value="Email address *" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full text-xs font-medium" :value="old('email', $lead->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="phone" value="Phone number" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="phone" name="phone" class="mt-1.5 block w-full text-xs font-medium" :value="old('phone', $lead->phone)" />
                </div>
                <div>
                    <x-input-label for="country" value="Country of residence" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="country" name="country" class="mt-1.5 block w-full text-xs font-medium" :value="old('country', $lead->country)" />
                </div>
                <div>
                    <x-input-label for="lead_source_id" value="Acquisition Source" class="text-xs font-semibold text-slate-700" />
                    <select id="lead_source_id" name="lead_source_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Select source...</option>
                        @foreach($sources as $src)
                            <option value="{{ $src->id }}" @selected(old('lead_source_id', $lead->lead_source_id) == $src->id)>{{ $src->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div>
            <h3 class="apple-subheading text-sm font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Study Preferences</h3>
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <x-input-label for="preferred_destination" value="Target Destination" class="text-xs font-semibold text-slate-700" />
                    <select id="preferred_destination" name="preferred_destination" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Select destination...</option>
                        @foreach(['United Kingdom', 'USA', 'Canada', 'Australia', 'Europe', 'Malaysia'] as $d)
                            <option @selected(old('preferred_destination', $lead->preferred_destination) === $d)>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="preferred_level" value="Degree Level" class="text-xs font-semibold text-slate-700" />
                    <select id="preferred_level" name="preferred_level" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Select level...</option>
                        @foreach(['Foundation', 'Undergraduate', 'Pre-Masters', 'Masters', 'PhD'] as $l)
                            <option @selected(old('preferred_level', $lead->preferred_level) === $l)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="preferred_subject" value="Intended Subject" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="preferred_subject" name="preferred_subject" class="mt-1.5 block w-full text-xs font-medium" :value="old('preferred_subject', $lead->preferred_subject)" />
                </div>
            </div>
        </div>

        @if($lead->exists)
            <div>
                <h3 class="apple-subheading text-sm font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Lead Status</h3>
                <div class="max-w-xs">
                    <x-input-label for="status" value="Pipeline Status" class="text-xs font-semibold text-slate-700" />
                    <select id="status" name="status" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        @foreach(array_merge(App\Models\Lead::MANUAL_STATUSES, ($lead->status ?? null) === 'converted' ? ['converted'] : []) as $s)
                            <option value="{{ $s }}" @selected(old('status', $lead->status) === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        <div>
            <x-input-label for="notes" value="Notes" class="text-xs font-semibold text-slate-700" />
            <textarea id="notes" name="notes" rows="3"
                      class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 p-3 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20"
                      placeholder="Add conversation notes, questions asked, or follow-up timelines...">{{ old('notes', $lead->notes) }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <x-primary-button>{{ $lead->exists ? 'Save Changes' : 'Create Lead' }}</x-primary-button>
            <x-secondary-button :href="$lead->exists ? route('leads.show', $lead) : route('leads.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
