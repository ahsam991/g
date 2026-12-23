<x-layouts.crm title="Scholarships">
    <x-page-header title="Scholarships" subtitle="Scholarships offered by partner universities.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.scholarships.create')"><span>Add scholarship</span></x-primary-button>
        </x-slot:actions>
    </x-page-header>

    @if($scholarships->isEmpty())
        <x-empty-state title="No scholarships yet" description="Add the scholarships your partner universities offer." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($scholarships as $scholarship)
                    <li class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <p class="break-words text-sm font-semibold text-slate-900">{{ $scholarship->name }}</p>
                            <p class="break-words text-xs text-slate-600">{{ $scholarship->university->name }}{{ $scholarship->amount ? ' · '.$scholarship->amount : '' }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$scholarship->active ? 'active' : 'inactive'" />
                            <a href="{{ route('admin.scholarships.edit', $scholarship) }}" class="inline-flex min-h-[44px] items-center text-xs font-semibold text-blue hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.scholarships.destroy', $scholarship) }}" x-data x-on:submit.prevent="confirm('Delete this scholarship?') && $el.submit()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="min-h-[44px] text-xs font-semibold text-red-700 hover:underline">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-4">{{ $scholarships->links() }}</div>
    @endif
</x-layouts.crm>
