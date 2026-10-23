<x-layouts.crm title="Document Fields">
    <x-page-header title="Document Fields" subtitle="Every field here appears as an upload box for the students it applies to.">
        <x-slot:actions>
            <x-primary-button :href="route('admin.document-types.create')">
                <span>Add document field</span>
            </x-primary-button>
        </x-slot:actions>
    </x-page-header>

    <div class="apple-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-xs">
                <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Field</th>
                        <th class="px-4 py-3">Applies to</th>
                        <th class="px-4 py-3">Accepts</th>
                        <th class="px-4 py-3">Max size</th>
                        <th class="px-4 py-3">Required</th>
                        <th class="px-4 py-3">Files</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($types as $type)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="block font-semibold text-slate-900">{{ $type->name }}</span>
                                <span class="font-mono text-[11px] text-slate-500">{{ $type->fieldName() }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ ['home' => 'Home students', 'international' => 'International', 'both' => 'Everyone'][$type->applies_to] }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $type->allowed_mimes ?: 'Any allowed type' }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ number_format($type->max_size_kb / 1024, 1) }} MB</td>
                            <td class="px-4 py-3 text-slate-700">{{ $type->is_required ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 font-mono text-slate-700">{{ $type->documents_count }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$type->active ? 'active' : 'inactive'" /></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.document-types.edit', $type) }}" class="font-semibold text-blue hover:underline">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.crm>
