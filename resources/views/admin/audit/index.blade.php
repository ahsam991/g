<x-layouts.crm title="Security Audit Log">
    <x-page-header title="Security Audit Log" subtitle="Comprehensive immutable record of actions, role changes, and data mutations. Sensitive secrets are redacted." />

    <x-data-table :rows="$logs" :searchable="false">
        <x-slot:head>
            <th class="px-4 py-3.5">Timestamp</th>
            <th class="px-4 py-3.5">Actor</th>
            <th class="px-4 py-3.5">Action Event</th>
            <th class="px-4 py-3.5">Target Entity</th>
            <th class="px-4 py-3.5">Field Modifications</th>
        </x-slot:head>

        <x-slot:body>
            @forelse($logs as $log)
                <tr class="align-top hover:bg-slate-50/70 transition-colors">
                    <td class="whitespace-nowrap px-4 py-3.5 font-mono text-[11px] text-slate-500 font-medium">
                        {{ $log->created_at?->format('d M Y H:i:s') }}
                    </td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center gap-2">
                            <div class="grid h-6 w-6 place-items-center rounded-lg bg-slate-100 text-[10px] font-bold text-slate-700">
                                {{ Str::upper(Str::substr($log->user?->name ?? 'S', 0, 1)) }}
                            </div>
                            <span class="font-semibold text-slate-900">{{ $log->user?->name ?? 'System Process' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3.5">
                        <x-status-badge :status="$log->action" />
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-semibold text-slate-800">{{ class_basename($log->auditable_type) }}</p>
                        <p class="font-mono text-[10px] text-slate-400">Record ID #{{ $log->auditable_id }}</p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-500 font-mono">
                        {{ Str::limit(implode(', ', array_keys($log->after ?? [])), 90) ?: '—' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-0"><x-empty-state title="No audit entries logged yet" message="Audit logs are written automatically on security and data events." /></td>
                </tr>
            @endforelse
        </x-slot:body>
    </x-data-table>
</x-layouts.crm>
