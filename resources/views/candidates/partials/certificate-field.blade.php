{{-- Links a record to one of the student's uploaded certificates. Needs $documents and $control. --}}
<label class="text-xs font-semibold text-slate-700">Uploaded certificate
    <select name="candidate_document_id" class="{{ $control }}">
        <option value="">{{ $documents->isEmpty() ? 'None uploaded yet' : 'Not linked' }}</option>
        @foreach($documents as $doc)
            <option value="{{ $doc->id }}" @selected(old('candidate_document_id') == $doc->id)>{{ $doc->documentType->name }}{{ $doc->subtype ? ' · '.$doc->subtype : '' }} · {{ $doc->original_name ?: $doc->file_name }}</option>
        @endforeach
    </select>
</label>
