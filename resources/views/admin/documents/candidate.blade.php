<x-layouts.crm :title="$candidate->first_name.' '.$candidate->last_name.' — Documents'">
    <div class="mb-4">
        <a href="{{ route('candidates.show', $candidate) }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Student Profile</span>
        </a>
    </div>

    <x-page-header :title="$candidate->first_name.' '.$candidate->last_name" :subtitle="$candidate->uid.' · Verification & Document Dossier'">
        <x-slot:actions>
            <x-primary-button :href="route('admin.documents.upload', $candidate)">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                <span>Upload Document</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Document Progress Meter --}}
    <div class="apple-card mb-6 p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="apple-subheading text-base font-bold text-slate-900">Verification Progress</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">{{ $verifiedTypeIds->intersect($requiredTypes)->count() }} of {{ $requiredTypes->count() }} mandatory documents verified. Optional documents are not counted here.</p>
            </div>
            <span class="apple-heading text-2xl font-bold {{ $progress >= 100 ? 'text-emerald-600' : 'text-blue' }} tabular-nums">{{ $progress }}%</span>
        </div>
        <div class="mt-3.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
            <div class="h-full rounded-full transition-all duration-500 {{ $progress >= 100 ? 'bg-emerald-500' : ($progress >= 50 ? 'bg-blue' : 'bg-amber-400') }}"
                 style="width: {{ $progress }}%"></div>
        </div>
    </div>

    {{-- Pending Requests --}}
    @if($requests->isNotEmpty())
    <div class="mb-6 rounded-2xl border border-amber-200/80 bg-amber-50/70 p-5 shadow-sm backdrop-blur-sm">
        <h3 class="text-xs font-bold uppercase tracking-wider text-amber-900">Outstanding Document Requests</h3>
        <div class="mt-3 space-y-2">
            @foreach($requests as $req)
                <div class="flex items-center justify-between rounded-xl bg-white/90 p-3 shadow-sm border border-amber-200/60 text-xs">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $req->documentType->name }}</p>
                        @if($req->message)
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $req->message }}</p>
                        @endif
                    </div>
                    @if($req->due_date)
                        <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Due {{ $req->due_date->format('d M Y') }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Request a Document Trigger & Form --}}
    @can('documents.request')
    <div class="mb-6" x-data="{ open: false }">
        <button @click="open = !open" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-blue hover:underline">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            <span>Request Additional Document from Candidate</span>
        </button>

        <form method="POST" action="{{ route('admin.documents.request', $candidate) }}" x-show="open" x-cloak
              x-transition:enter="transition ease-out duration-150"
              x-transition:enter-start="opacity-0 -translate-y-2"
              x-transition:enter-end="opacity-100 translate-y-0"
              class="apple-card mt-3 p-5">
            @csrf
            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <x-input-label value="Document Type" class="text-xs font-semibold text-slate-700" />
                    <select name="document_type_id" required class="mt-1.5 w-full rounded-xl border border-slate-200/80 bg-white/95 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        @foreach($types as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label value="Target Due Date" class="text-xs font-semibold text-slate-700" />
                    <input type="date" name="due_date" min="{{ now()->addDay()->toDateString() }}" max="{{ now()->addYears(5)->subDay()->toDateString() }}" onclick="this.showPicker?.()" class="mt-1.5 w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                </div>
                <div>
                    <x-input-label value="Instruction / Note" class="text-xs font-semibold text-slate-700" />
                    <input type="text" name="message" placeholder="e.g. Scanned copy in PDF format" class="mt-1.5 w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                </div>
            </div>
            <div class="mt-4 flex items-center justify-end gap-2">
                <button type="button" @click="open = false" class="apple-press rounded-xl px-3 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-800">Cancel</button>
                <button type="submit" class="apple-press rounded-xl bg-[#8B6508] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#B8860B]">Send Request</button>
            </div>
        </form>
    </div>
    @endcan

    {{-- Documents, mandatory first. A type can hold several files, e.g. one transcript per qualification. --}}
    @foreach([['Mandatory documents', true], ['Optional documents', false]] as [$heading, $mandatory])
        @php($group = $types->filter(fn ($type) => $requiredTypes->contains($type->id) === $mandatory))
        @continue($group->isEmpty())
        <section class="mb-8">
            <div class="mb-4 flex flex-wrap items-center gap-3">
                <h3 class="apple-subheading text-base font-bold text-slate-900">{{ $heading }}</h3>
                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $mandatory ? 'bg-rose-50 text-rose-700 ring-1 ring-rose-200' : 'bg-slate-100 text-slate-600' }}">
                    {{ $group->filter(fn ($type) => $documents->contains('document_type_id', $type->id))->count() }} of {{ $group->count() }} uploaded
                </span>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($group as $type)
                    @php($docs = $documents->where('document_type_id', $type->id))
                    <div class="apple-card flex flex-col justify-between p-5 {{ $docs->isEmpty() ? 'border-dashed '.($mandatory ? 'border-rose-200' : 'border-slate-300') : '' }}">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <h4 class="apple-subheading text-sm font-bold text-slate-900">{{ $type->name }}</h4>
                                <span class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-bold {{ $mandatory ? 'bg-rose-50 text-rose-600 ring-1 ring-rose-200' : 'bg-slate-100 text-slate-500' }}">{{ $mandatory ? 'Mandatory' : 'Optional' }}</span>
                            </div>
                            <p class="mt-2 text-xs leading-relaxed text-slate-500">{{ $type->description ?? 'No help text for this document.' }}</p>

                            @foreach($docs as $doc)
                                <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50/70 p-3 text-xs">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="min-w-0 truncate font-semibold text-slate-800" title="{{ $doc->file_name }}">{{ $doc->subtype ? $doc->subtype.' · ' : '' }}{{ $doc->original_name ?: $doc->file_name }}</p>
                                        <x-status-badge :status="$doc->status" />
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-slate-500">
                                        <a href="{{ route('admin.documents.versions', $doc) }}" class="font-semibold text-blue hover:underline">v{{ $doc->version }}</a>
                                        &bull; {{ number_format($doc->file_size / 1024, 0) }} KB &bull; {{ $doc->updated_at->diffForHumans() }}
                                    </p>
                                    @if($doc->expiry_date)
                                        <p class="mt-1 text-[11px] font-semibold {{ $doc->isExpired() ? 'text-rose-600' : ($doc->isExpiringSoon() ? 'text-amber-600' : 'text-slate-500') }}">Expires {{ $doc->expiry_date->format('d M Y') }}</p>
                                    @endif
                                    @if($doc->rejection_reason)
                                        <p class="mt-2 rounded-xl border border-rose-200/60 bg-rose-50/80 p-3 font-medium text-rose-800"><span class="font-bold">Rejected:</span> {{ $doc->rejection_reason }}</p>
                                    @endif

                                    <div class="mt-3 flex flex-wrap items-center gap-1.5">
                                        @php($small = 'apple-press inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50')
                                        <a href="{{ route('admin.documents.preview', $doc) }}" target="_blank" class="{{ $small }}">Preview</a>
                                        <a href="{{ route('admin.documents.download', $doc) }}" class="{{ $small }}">Download</a>
                                        <a href="{{ route('admin.documents.upload', ['candidate' => $candidate, 'replace' => $doc->id]) }}" class="{{ $small }}">Replace</a>
                                        @can('delete', $doc)
                                            <form method="POST" action="{{ route('admin.documents.destroy', $doc) }}" x-data x-on:submit.prevent="confirm('Delete this document and all its versions? This cannot be undone.') && $el.submit()">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="apple-press rounded-lg px-2.5 py-1 text-xs font-semibold text-red-700 hover:underline">Delete</button>
                                            </form>
                                        @endcan
                                        @can('documents.verify')
                                            @if(in_array($doc->status, ['pending', 'under_review']))
                                                <form method="POST" action="{{ route('admin.documents.verify', $doc) }}">
                                                    @csrf
                                                    <button type="submit" class="apple-press rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20 hover:bg-emerald-100">Verify</button>
                                                </form>

                                                <div x-data="{ rejectOpen: false }">
                                                    <button @click="rejectOpen = true" class="apple-press rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-600/20 hover:bg-rose-100">Reject</button>

                                                    {{-- Reject Modal Sheet --}}
                                                    <template x-teleport="body">
                                                    <div x-show="rejectOpen" x-cloak
                                                         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4">
                                                        <div @click.outside="rejectOpen = false" class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl">
                                                            <h4 class="apple-heading text-sm font-bold text-slate-900">Reject Document: {{ $type->name }}</h4>
                                                            <p class="mt-1 text-xs text-slate-500">Provide feedback to the student explaining why this document cannot be verified.</p>
                                                            <form method="POST" action="{{ route('admin.documents.reject', $doc) }}" class="mt-3 space-y-3">
                                                                @csrf
                                                                <textarea name="rejection_reason" required placeholder="Specify reason (e.g. blurry image, expired certificate)..." rows="3" class="w-full rounded-xl border border-slate-200 p-2.5 text-xs font-medium text-slate-800 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20"></textarea>
                                                                <div class="flex items-center justify-end gap-2">
                                                                    <button type="button" @click="rejectOpen = false" class="apple-press rounded-xl px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-100">Cancel</button>
                                                                    <button type="submit" class="apple-press rounded-xl bg-gradient-to-b from-rose-600 to-rose-700 px-3.5 py-1.5 text-xs font-semibold text-white shadow-sm">Confirm Rejection</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    </template>
                                                </div>
                                            @endif
                                            @if($doc->status === 'rejected')
                                                @can('documents.reverse')
                                                    <form method="POST" action="{{ route('admin.documents.reverse', $doc) }}">
                                                        @csrf
                                                        <button type="submit" class="apple-press rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-300 hover:bg-amber-100">Reverse Rejection</button>
                                                    </form>
                                                @endcan
                                            @endif
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5">
                            @if($type->active && $docs->isEmpty())
                                <x-primary-button :href="route('admin.documents.upload', ['candidate' => $candidate, 'type' => $type->id])" class="w-full justify-center">Upload File</x-primary-button>
                            @elseif($type->active)
                                <x-secondary-button :href="route('admin.documents.upload', ['candidate' => $candidate, 'type' => $type->id])" class="w-full justify-center">Add another file</x-secondary-button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</x-layouts.crm>
