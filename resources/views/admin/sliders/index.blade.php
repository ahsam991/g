<x-layouts.crm title="Hero Carousel Sliders">
    <x-page-header title="Hero Carousel Sliders" subtitle="Visual presentation slides displayed prominently on the public homepage.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.sliders.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add Slide</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    @if($sliders->isEmpty())
        <x-empty-state title="No hero slides created yet" description="Add carousel banners for campaign promotion." />
    @else
        <div class="apple-card overflow-hidden" x-data="sliderReorder()">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/60 select-none">
                        <tr>
                            <th class="w-10 px-4 py-3.5"></th>
                            <th class="px-4 py-3.5">Media Preview</th>
                            <th class="px-4 py-3.5">Headline Title</th>
                            <th class="px-4 py-3.5">Highlight Badge</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white/50">
                        @foreach($sliders as $slider)
                            <tr class="group hover:bg-slate-50/70 transition-colors" data-id="{{ $slider->id }}">
                                <td class="px-4 py-3.5 text-center text-slate-400 cursor-grab active:cursor-grabbing">
                                    <svg class="mx-auto h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($slider->image)
                                        <img src="{{ asset('storage/' . $slider->image) }}" alt="" class="h-12 w-20 rounded-xl object-cover ring-1 ring-slate-200 shadow-sm">
                                    @else
                                        <div class="flex h-12 w-20 items-center justify-center rounded-xl bg-slate-100 text-[10px] text-slate-400 font-medium">No Image</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-slate-900 group-hover:text-blue transition-colors">{{ Str::limit($slider->title, 55) }}</td>
                                <td class="px-4 py-3.5">
                                    @if($slider->badge_text)
                                        <span class="rounded-md bg-blue/10 px-2.5 py-1 text-[11px] font-semibold text-blue">{{ $slider->badge_text }}</span>
                                    @else
                                        <span class="text-slate-400 italic">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-status-badge :status="$slider->active ? 'active' : 'inactive'" />
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.sliders.edit', $slider) }}" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-blue hover:bg-blue/10 transition-colors">Edit</a>
                                        <form method="POST" action="{{ route('admin.sliders.destroy', $slider) }}" onsubmit="return confirm('Delete this slide?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="apple-press inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <script>
        function sliderReorder() {
            return {
                init() {
                    // Alpine component initialization for drag and drop reordering
                }
            }
        }
    </script>
</x-layouts.crm>
