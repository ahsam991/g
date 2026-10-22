<x-layouts.crm title="Student Testimonials">
    <x-page-header title="Student Testimonials" subtitle="Success stories and verified reviews featured across marketing pages.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.testimonials.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add Testimonial</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    @if($testimonials->isEmpty())
        <x-empty-state title="No student testimonials published yet" description="Feature real student experiences, visa success, and university acceptance." />
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($testimonials as $t)
                <div class="apple-card apple-card-hover p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-3">
                            @if($t->photo)
                                <img src="{{ asset('storage/' . $t->photo) }}" alt="" class="h-11 w-11 rounded-2xl object-cover ring-2 ring-white shadow-sm">
                            @else
                                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-50 text-2xl shadow-inner select-none ring-1 ring-amber-200/60">
                                    {{ $t->country_flag ?: '🎓' }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 text-xs">{{ $t->name }}</p>
                                <p class="text-[11px] font-semibold text-blue mt-0.5">{{ $t->visa_type }}</p>
                            </div>
                        </div>

                        {{-- Rating Stars --}}
                        <div class="flex gap-0.5 mb-2.5">
                            @for($s = 0; $s < $t->rating; $s++)
                                <svg class="h-3.5 w-3.5 text-[#F4B544]" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>

                        <p class="text-xs font-medium text-slate-600 italic leading-relaxed">"{{ Str::limit($t->quote, 110) }}"</p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <x-status-badge :status="$t->active ? 'active' : 'inactive'" />
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.testimonials.edit', $t) }}" class="apple-press text-xs font-semibold text-blue hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Delete this testimonial?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="apple-press text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.crm>
