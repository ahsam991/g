<x-layouts.crm title="Services">
    <x-page-header title="Consultancy Services" subtitle="Specialized education and visa advisory services displayed across marketing touchpoints.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.services.create')">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                <span>Add Service</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    @if($services->isEmpty())
        <x-empty-state title="No services created yet" description="Publish consultancy offerings like Visa Support, University Selection, Test Prep." />
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $service)
                <div class="apple-card apple-card-hover p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-4">
                            @if($service->icon_svg)
                                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-blue/10 text-blue shadow-inner ring-1 ring-blue/20">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $service->icon_svg }}"/></svg>
                                </div>
                            @else
                                <div class="grid h-11 w-11 place-items-center rounded-2xl bg-slate-100 text-slate-700 font-bold text-sm">
                                    {{ Str::substr($service->title, 0, 1) }}
                                </div>
                            @endif

                            <div class="flex items-center gap-1.5">
                                @if($service->featured)
                                    <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-800 ring-1 ring-amber-300">Featured</span>
                                @endif
                                <x-status-badge :status="$service->active ? 'active' : 'inactive'" />
                            </div>
                        </div>

                        <h3 class="apple-heading text-base font-bold text-slate-900">{{ $service->title }}</h3>
                        <p class="mt-1.5 text-xs font-medium text-slate-500 leading-relaxed">{{ Str::limit($service->short_description, 95) }}</p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('admin.services.edit', $service) }}" class="apple-press inline-flex items-center gap-1 text-xs font-semibold text-blue hover:underline">
                            <span>Edit Service</span>
                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="apple-press text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layouts.crm>
