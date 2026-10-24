<x-layouts.crm title="Backups">
    <x-page-header title="Backups" :subtitle="'Nightly at 02:00. The newest '.$keep.' are kept. Keep Hostinger snapshots on as a second copy.'">
        <x-slot:actions>
            <form method="POST" action="{{ route('admin.backups.store') }}">@csrf
                <x-primary-button>Back up now</x-primary-button>
            </form>
        </x-slot:actions>
    </x-page-header>

    @if($backups->isEmpty())
        <x-empty-state title="No backups yet" description="The first backup runs tonight, or press Back up now." />
    @else
        <div class="apple-card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach($backups as $backup)
                    <li class="flex flex-col gap-2 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="text-sm">
                            <p class="font-semibold text-slate-900">{{ $backup->created_at->setTimezone(config('app.display_timezone'))->format('j M Y, H:i') }}</p>
                            <p class="text-xs text-slate-600">{{ $backup->status === 'ok' ? $backup->tables.' tables · '.number_format($backup->size_bytes / 1024, 1).' KB' : 'Failed: '.$backup->error }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-status-badge :status="$backup->status === 'ok' ? 'complete' : 'failed'" :tone="$backup->status === 'ok' ? 'success' : 'danger'" />
                            @if($backup->status === 'ok')
                                <a href="{{ route('admin.backups.download', $backup) }}" class="inline-flex min-h-[44px] items-center text-xs font-semibold text-blue hover:underline">Download</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</x-layouts.crm>
