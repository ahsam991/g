@php
    // Per-type rules the form needs: which sub-options, whether it expires, and which files it accepts.
    $rules = $types->when($replacing, fn ($c) => $c->push($replacing->documentType))->mapWithKeys(fn ($type) => [$type->id => [
        'help' => $type->description,
        'expires' => $type->has_expiry,
        'subtypes' => $type->subtypes(),
        'accept' => array_values(array_intersect(['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'], $type->allowedMimesArray() ?: ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'])),
        'maxMb' => round(min($type->max_size_kb ?: 10240, 10240) / 1024, 1),
    ]]);
    $selected = (string) ($replacing?->document_type_id ?? old('document_type_id', request('type', $types->first()?->id)));
    $control = 'mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20';
@endphp
<x-layouts.crm title="Upload Document">
    <x-page-header :title="$replacing ? 'Upload New Version' : 'Upload Document'" :subtitle="$candidate->full_name.' · '.$candidate->uid">
        <x-slot:actions>
            <x-secondary-button :href="route('admin.documents.candidate', $candidate)">Back to documents</x-secondary-button>
        </x-slot:actions>
    </x-page-header>

    <form method="POST" action="{{ route('admin.documents.store', $candidate) }}" enctype="multipart/form-data"
          class="apple-card mx-auto max-w-2xl space-y-5 p-6"
          x-data="{
              rules: @js($rules),
              type: @js($selected),
              subtype: @js((string) old('subtype', $replacing?->subtype)),
              single: @js((bool) $replacing),
              files: [],
              get rule() { return this.rules[this.type] ?? { help: '', expires: false, subtypes: [], accept: [], maxMb: 10 } },
              setFiles(list) {
                  const box = new DataTransfer();
                  list.forEach(file => box.items.add(file));
                  this.$refs.input.files = box.files;
                  this.files = list;
              },
              add(list) { this.setFiles(this.single ? [...list].slice(0, 1) : [...this.files, ...list]) },
              remove(index) { this.setFiles(this.files.filter((file, i) => i !== index)) },
              problem(file) {
                  if (! this.rule.accept.includes(file.name.split('.').pop().toLowerCase())) return 'This document accepts only: ' + this.rule.accept.join(', ');
                  if (file.size > this.rule.maxMb * 1024 * 1024) return 'Larger than ' + this.rule.maxMb + ' MB';
                  return '';
              },
          }">
        @csrf

        <div>
            <x-input-label for="document_type_id" value="Document type *" class="text-xs font-semibold text-slate-700" />
            @if($replacing)
                <input type="hidden" name="document_type_id" value="{{ $replacing->document_type_id }}">
                <input type="hidden" name="replace" value="{{ $replacing->id }}">
                <p class="mt-1.5 text-sm font-semibold text-slate-900">{{ $replacing->documentType->name }}</p>
                <p class="mt-1 text-xs text-slate-500">Replaces {{ $replacing->file_name }}. The old file stays in the version history.</p>
            @else
                <select id="document_type_id" name="document_type_id" required x-model="type" @change="subtype = ''" class="{{ $control }}">
                    @foreach([['Mandatory', true], ['Optional', false]] as [$group, $isRequired])
                        <optgroup label="{{ $group }}">
                            @foreach($types->where('is_required', $isRequired) as $type)
                                <option value="{{ $type->id }}" @selected($selected === (string) $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500" x-text="rule.help"></p>
            @endif
            <x-input-error :messages="$errors->get('document_type_id')" class="mt-1" />
        </div>

        <div x-show="rule.subtypes.length" x-cloak>
            <x-input-label for="subtype" value="Which one? *" class="text-xs font-semibold text-slate-700" />
            <select id="subtype" name="subtype" x-model="subtype" :disabled="! rule.subtypes.length" :required="rule.subtypes.length > 0" class="{{ $control }}">
                <option value="">Select...</option>
                <template x-for="option in rule.subtypes" :key="option">
                    <option :value="option" x-text="option === 'MOI' ? 'MOI (Medium of Instruction letter)' : option" :selected="option === subtype"></option>
                </template>
            </select>
            <x-input-error :messages="$errors->get('subtype')" class="mt-1" />
        </div>

        <div>
            <p class="text-xs font-semibold text-slate-700">{{ $replacing ? 'File *' : 'Files *' }}</p>
            <div class="mt-1.5 rounded-xl border-2 border-dashed border-line p-8 text-center transition-colors hover:border-orange/50"
                 x-on:dragover.prevent="$el.classList.add('border-orange')"
                 x-on:dragleave.prevent="$el.classList.remove('border-orange')"
                 x-on:drop.prevent="$el.classList.remove('border-orange'); add($event.dataTransfer.files)">
                <svg class="mx-auto h-10 w-10 text-muted" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5a4.5 4.5 0 0 1-1.41-8.775 5.25 5.25 0 0 1 10.233-2.33 3 3 0 0 1 3.758 3.848A3.752 3.752 0 0 1 18 19.5H6.75Z"/></svg>
                <p class="mt-2 text-sm text-muted">Drag and drop here, or</p>
                <label class="mt-2 inline-block cursor-pointer rounded-xl bg-[#8B6508] px-4 py-2 text-sm font-semibold text-white hover:bg-[#B8860B]">
                    <span x-text="files.length && ! single ? 'Add another file' : 'Choose file'">Choose file</span>
                    <input x-ref="input" type="file" name="files[]" @if(! $replacing) multiple @endif class="sr-only"
                           :accept="rule.accept.map(ext => '.' + ext).join(',')" @change="add($event.target.files)">
                </label>
                <p class="mt-2 text-xs text-muted" x-text="rule.accept.join(', ').toUpperCase() + ' · up to ' + rule.maxMb + ' MB each'"></p>
            </div>
            @unless($replacing)
                <p class="mt-1.5 text-xs text-slate-500">Upload one file now and more later, or up to 10 together. Each file is kept as its own document.</p>
            @endunless

            <ul class="mt-3 space-y-2" x-show="files.length" x-cloak>
                <template x-for="(file, i) in files" :key="i + file.name">
                    <li class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs">
                        <span class="min-w-0">
                            <span class="block truncate font-semibold text-slate-800" x-text="file.name"></span>
                            <span class="text-slate-500" x-text="(file.size / 1024 / 1024).toFixed(1) + ' MB'"></span>
                            <span class="font-semibold text-red-700" x-text="problem(file)"></span>
                        </span>
                        <button type="button" @click="remove(i)" class="font-semibold text-red-700 hover:underline" :aria-label="'Remove ' + file.name">Remove</button>
                    </li>
                </template>
            </ul>
            <x-input-error :messages="$errors->get('files')" class="mt-1" />
            <x-input-error :messages="$errors->get('files.*')" class="mt-1" />
            <x-input-error :messages="$errors->get('replace')" class="mt-1" />
        </div>

        <div x-show="rule.expires" x-cloak>
            <x-input-label for="expiry_date" value="Expiry date (optional)" class="text-xs font-semibold text-slate-700" />
            <input id="expiry_date" type="date" name="expiry_date" value="{{ old('expiry_date') }}" :disabled="! rule.expires"
                   min="{{ now()->addDay()->toDateString() }}" max="{{ now()->addYears(20)->subDay()->toDateString() }}"
                   onclick="this.showPicker?.()" class="{{ $control }}">
            <x-input-error :messages="$errors->get('expiry_date')" class="mt-1" />
        </div>

        <div class="flex items-center justify-end gap-3">
            <x-secondary-button :href="route('admin.documents.candidate', $candidate)">Cancel</x-secondary-button>
            <x-primary-button x-bind:disabled="! files.length || files.some(file => problem(file))">Upload</x-primary-button>
        </div>
    </form>
</x-layouts.crm>
