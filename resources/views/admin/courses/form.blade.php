<x-layouts.crm :title="$course->exists ? 'Edit Course' : 'New Course'">
    <x-page-header :title="$course->exists ? 'Edit Course' : 'New Course'" />

    @php($selectedIntakes = old('intakes', $course->intakes->pluck('id')->all()))
    <form method="POST"
          action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
          class="mx-auto max-w-2xl space-y-6 rounded-xl border border-line bg-white p-6 shadow-sm">
        @csrf
        @if($course->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-ink">Course name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $course->name) }}" required
                   class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-ink">University <span class="text-red-500">*</span></label>
                <select name="university_id" required class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm focus:border-[#8B6508] focus:ring-navy">
                    <option value="">Select university</option>
                    @foreach($universities as $uni)
                        <option value="{{ $uni->id }}" @selected(old('university_id', $course->university_id) == $uni->id)>{{ $uni->name }}</option>
                    @endforeach
                </select>
                @error('university_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-ink">Study level</label>
                <select name="study_level_id" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm focus:border-[#8B6508] focus:ring-navy">
                    <option value="">Not set</option>
                    @foreach($studyLevels as $level)
                        <option value="{{ $level->id }}" @selected(old('study_level_id', $course->study_level_id) == $level->id)>{{ $level->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-ink">Subject</label>
                <select name="subject_id" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm focus:border-[#8B6508] focus:ring-navy">
                    <option value="">Not set</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" @selected(old('subject_id', $course->subject_id) == $subject->id)>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-ink">Duration (months)</label>
                <input type="number" name="duration_months" min="1" max="120" value="{{ old('duration_months', $course->duration_months) }}"
                       class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div>
                <label class="block text-sm font-medium text-ink">Tuition (GBP)</label>
                <input type="number" step="0.01" min="0" name="tuition_fee_gbp" value="{{ old('tuition_fee_gbp', $course->tuition_fee_gbp) }}"
                       class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">
            </div>
            <div>
                <label class="block text-sm font-medium text-ink">IELTS minimum</label>
                <input type="number" step="0.5" min="0" max="9" name="ielts_min" value="{{ old('ielts_min', $course->ielts_min) }}"
                       class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">
            </div>
            <div>
                <label class="block text-sm font-medium text-ink">GPA minimum</label>
                <input type="number" step="0.01" min="0" max="4" name="gpa_min" value="{{ old('gpa_min', $course->gpa_min) }}"
                       class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">
            </div>
        </div>

        <fieldset>
            <legend class="text-sm font-medium text-ink">Intakes and application deadlines</legend>
            <div class="mt-2 space-y-2">
                @foreach($intakes as $intake)
                    @php($pivot = $course->intakes->firstWhere('id', $intake->id)?->pivot)
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="flex w-32 items-center gap-2 text-sm text-ink">
                            <input type="checkbox" name="intakes[]" value="{{ $intake->id }}" @checked(in_array($intake->id, $selectedIntakes)) class="rounded border-line text-navy focus:ring-navy">
                            {{ $intake->name }}
                        </label>
                        <input type="date" name="deadlines[{{ $intake->id }}]" value="{{ old('deadlines.' . $intake->id, $pivot?->application_deadline ? \Carbon\Carbon::parse($pivot->application_deadline)->toDateString() : null) }}"
                               aria-label="{{ $intake->name }} application deadline"
                               class="rounded-lg border border-line bg-canvas px-3 py-2 text-sm focus:border-[#8B6508] focus:ring-navy">
                    </div>
                @endforeach
            </div>
        </fieldset>

        @php($selectedDocs = old('required_documents', $course->exists ? $course->requiredDocuments->pluck('id')->all() : []))
        <fieldset>
            <legend class="text-sm font-medium text-ink">Required documents</legend>
            <p class="text-xs text-muted">Each application to this course gets a checklist of these documents.</p>
            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                @foreach($documentTypes as $docType)
                    <label class="flex min-h-[44px] items-center gap-2 text-sm text-ink">
                        <input type="checkbox" name="required_documents[]" value="{{ $docType->id }}" @checked(in_array($docType->id, $selectedDocs)) class="rounded border-line text-navy focus:ring-navy">
                        {{ $docType->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div>
            <label class="block text-sm font-medium text-ink">Entry requirements</label>
            <textarea name="requirements" rows="3" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">{{ old('requirements', $course->requirements) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-ink">Description</label>
            <textarea name="description" rows="4" class="mt-1 block w-full rounded-lg border border-line bg-canvas px-4 py-2.5 text-sm shadow-sm focus:border-[#8B6508] focus:ring-navy">{{ old('description', $course->description) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-ink">
            <input type="checkbox" name="active" value="1" @checked(old('active', $course->exists ? $course->active : true)) class="rounded border-line text-navy focus:ring-navy">
            Active (visible in the catalogue)
        </label>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.catalogue.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800">Cancel</a>
            <button type="submit" class="rounded-lg bg-navy px-5 py-2.5 text-sm font-semibold text-white shadow-sm">Save course</button>
        </div>
    </form>
</x-layouts.crm>
