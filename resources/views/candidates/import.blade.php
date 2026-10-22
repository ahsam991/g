<x-layouts.crm title="Import Students">
    <div class="mb-4">
        <a href="{{ route('candidates.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Students</span>
        </a>
    </div>

    <x-page-header title="Import Student Records"
                   subtitle="Bulk upload student spreadsheets exported from legacy databases or offline Excel workbooks." />

    @if(session('import_errors'))
        <div class="mb-6 rounded-2xl border border-amber-300 bg-amber-50/80 p-5 shadow-sm backdrop-blur-sm max-w-xl">
            <p class="font-bold text-amber-900 text-xs">Rows with Validation Issues</p>
            <ul class="mt-2 space-y-1 text-xs text-amber-800">
                @foreach(session('import_errors') as $error)
                    <li>Row {{ $error['row'] }} &mdash; {{ $error['reason'] }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('candidates.import.store') }}" enctype="multipart/form-data"
          class="apple-card max-w-xl p-6 sm:p-8 space-y-6">
        @csrf

        <div>
            <x-input-label for="file" value="Spreadsheet File (.xlsx, .csv)" class="text-xs font-semibold text-slate-700" />
            <input id="file" name="file" type="file" accept=".xlsx,.xls,.csv" required
                   class="mt-2 block w-full rounded-xl border border-slate-200/90 bg-white/90 p-3 text-xs text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" />
            <x-input-error :messages="$errors->get('file')" class="mt-1.5" />
            
            <div class="mt-3 rounded-xl bg-slate-50 p-3.5 border border-slate-100 text-xs text-slate-500 leading-relaxed font-medium">
                Supports Excel (.xlsx, .xls) and CSV up to 10 MB. Column headers are automatically normalized (e.g. "Mobile" &rarr; phone, "DOB" &rarr; date of birth). Minimum requirement per row: student name and email.
            </div>
        </div>

        <label class="apple-press flex items-start gap-3 rounded-xl border border-slate-200/80 bg-slate-50/50 p-3.5 cursor-pointer">
            <input type="hidden" name="skip_duplicates" value="0">
            <input type="checkbox" name="skip_duplicates" value="1" checked
                   class="mt-0.5 rounded border-slate-300 text-blue focus:ring-blue/30 h-4 w-4" />
            <span class="text-xs font-medium text-slate-700">
                Skip existing student duplicates
                <span class="block text-[11px] text-slate-400 font-normal mt-0.5">Matched automatically against existing records on email, phone, or passport.</span>
            </span>
        </label>

        <div class="flex items-center gap-3 pt-2">
            <x-primary-button>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5"/></svg>
                <span>Process Import</span>
            </x-primary-button>
            <x-secondary-button :href="route('candidates.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
