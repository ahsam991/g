{{-- Certificates that are uploaded but have no record yet. Needs $documents and $noun. --}}
@can('documents.view')
    @foreach($documents as $doc)
        <li class="flex items-start justify-between gap-4 py-3">
            <div class="min-w-0">
                <p class="font-semibold text-slate-800">{{ $doc->documentType->name }}{{ $doc->subtype ? ' · '.$doc->subtype : '' }}</p>
                <p class="mt-0.5 text-[11px] font-semibold text-amber-700">File uploaded. No {{ $noun }} details recorded for it yet.</p>
            </div>
            <a href="{{ route('admin.documents.preview', $doc) }}" target="_blank" class="shrink-0 text-xs font-semibold text-blue hover:underline">Preview</a>
        </li>
    @endforeach
@endcan
