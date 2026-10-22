<x-layouts.crm title="System Settings">
    <x-page-header title="System Settings" subtitle="Global organization parameters, branding, and notification variables." />

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6 max-w-4xl">
        @csrf
        @method('PUT')

        @foreach($groups as $group => $settings)
            <div class="apple-card p-6">
                <div class="flex items-center gap-2.5 border-b border-slate-100 pb-3 mb-5">
                    <div class="grid h-7 w-7 place-items-center rounded-lg bg-blue/10 text-blue font-bold text-xs">
                        {{ Str::upper(Str::substr($group, 0, 1)) }}
                    </div>
                    <h3 class="apple-subheading text-base font-bold capitalize text-slate-900">{{ $group }} Settings</h3>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach($settings as $setting)
                        <div>
                            <x-input-label :for="$setting->key" :value="$setting->label ?? $setting->key" class="text-xs font-semibold text-slate-700" />
                            <x-text-input :id="$setting->key" :name="'settings['.$setting->key.']'"
                                          class="mt-1.5 block w-full text-xs font-medium" :value="old('settings.'.$setting->key, $setting->value)" />
                            <p class="mt-1 font-mono text-[10px] text-slate-400">{{ $setting->key }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex justify-end pt-2">
            <x-primary-button>
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                <span>Save All Settings</span>
            </x-primary-button>
        </div>
    </form>
</x-layouts.crm>
