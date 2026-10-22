<x-layouts.crm title="Documents">
    <x-page-header title="Documents" :subtitle="$documents->total().' '.Str::plural('document', $documents->total()).' uploaded across student profiles'">
        <x-slot:actions>
            <x-primary-button :href="route('candidates.index')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                <span>Upload for Student</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Filters --}}
    <form method="GET" class="apple-card mb-6 p-4">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 items-center">
            <div class="relative min-w-0">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, UID, file name..."
                       class="w-full rounded-xl border border-slate-200/80 bg-white/90 pl-10 pr-4 py-2 text-xs font-medium text-slate-800 placeholder-slate-400 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
            </div>

            <select name="status" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                <option value="">All Verification Statuses</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>

            <select name="type" class="rounded-xl border border-slate-200/80 bg-white/90 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" onchange="this.form.submit()">
                <option value="">All Document Types</option>
                @foreach($types as $t)
                    <option value="{{ $t->id }}" @selected(request('type') == $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="apple-press w-full rounded-xl bg-gradient-to-b from-[#0B1F3A] to-[#061325] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:from-[#0E2A4F] hover:to-[#0B1F3A]">Filter</button>
                @if(request()->hasAny(['status', 'type', 'search', 'candidate']))
                    <a href="{{ route('admin.documents.index') }}" class="apple-press rounded-xl px-2.5 py-2 text-xs font-medium text-slate-500 hover:text-slate-800">Clear</a>
                @endif
            </div>
        </div>
    </form>

    {{-- Documents Table --}}
    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                    <tr>
                        <th class="px-4 py-3.5">Student</th>
                        <th class="px-4 py-3.5">Document File</th>
                        <th class="px-4 py-3.5">Type</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Uploaded</th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white/50">
                    @forelse($documents as $doc)
                        <tr class="group hover:bg-slate-50/70 transition-colors">
                            <td class="px-4 py-3.5">
                                <a href="{{ route('admin.documents.candidate', $doc->candidate) }}" class="font-semibold text-slate-900 group-hover:text-blue transition-colors">
                                    {{ $doc->candidate->first_name }} {{ $doc->candidate->last_name }}
                                </a>
                                <p class="font-mono text-[11px] text-slate-400 mt-0.5">{{ $doc->candidate->uid }}</p>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500 ring-1 ring-slate-200/60">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="max-w-[220px] truncate font-semibold text-slate-800">{{ $doc->file_name }}</p>
                                        <p class="text-[11px] text-slate-400 font-mono">v{{ $doc->version }} &bull; {{ number_format($doc->file_size / 1024, 0) }} KB</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="rounded-md bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700">
                                    {{ $doc->documentType->name }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <x-status-badge :status="$doc->status" />
                                @if($doc->expiry_date && $doc->isExpiringSoon())
                                    <span class="block mt-1 text-[10px] font-bold text-amber-600">Expires {{ $doc->expiry_date->diffForHumans() }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-slate-500 font-medium">
                                {{ $doc->created_at->diffForHumans() }}
                                @if($doc->creator)
                                    <p class="text-[10px] text-slate-400">by {{ $doc->creator->name }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if(in_array($doc->mime_type, ['application/pdf', 'image/jpeg', 'image/png']))
                                        <a href="{{ route('admin.documents.preview', $doc) }}" target="_blank"
                                           class="apple-press grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-sm hover:bg-slate-50 hover:text-blue transition-colors" title="Preview document">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.documents.download', $doc) }}"
                                       class="apple-press grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-sm hover:bg-slate-50 hover:text-blue transition-colors" title="Download original file">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
                                    </a>
                                    @can('documents.verify')
                                        @if($doc->status === 'pending' || $doc->status === 'under_review')
                                            <form method="POST" action="{{ route('admin.documents.verify', $doc) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="apple-press grid h-8 w-8 place-items-center rounded-lg bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20 shadow-sm hover:bg-emerald-100 transition-colors" title="Verify document">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-0">
                                <x-empty-state title="No documents found" message="Try searching for a different keyword or upload the first file." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($documents->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
                {{ $documents->withQueryString()->links() }}
            </div>
        @endif
    </div>
</x-layouts.crm>
