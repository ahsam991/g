<x-layouts.crm title="Document preview">
    <x-page-header :title="$document->documentType->name" :subtitle="$document->file_name">
        <x-slot:actions>
            <x-secondary-button :href="route('admin.documents.candidate', $document->candidate)">Back to documents</x-secondary-button>
            <x-primary-button :href="route('admin.documents.download', $document)">Download</x-primary-button>
        </x-slot:actions>
    </x-page-header>

    <div class="apple-card mx-auto max-w-4xl p-6">
        @if($paragraphs)
            <p class="mb-5 border-b border-slate-100 pb-3 text-xs text-slate-500">Text only. Download the file to see its layout and pictures.</p>
            <div class="space-y-3 text-sm leading-relaxed text-slate-800">
                @foreach($paragraphs as $paragraph)
                    <p class="break-words">{{ $paragraph }}</p>
                @endforeach
            </div>
        @else
            <p class="py-10 text-center text-sm text-slate-600">This file cannot be shown in the browser. Download it to open it in Word, or ask for a PDF copy.</p>
        @endif
    </div>
</x-layouts.crm>
