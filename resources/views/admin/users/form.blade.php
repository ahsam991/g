<x-layouts.crm :title="$user->exists ? 'Edit User' : 'Add User'">
    <div class="mb-4">
        <a href="{{ route('admin.users.index') }}" class="apple-press inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-slate-800">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            <span>Back to Users</span>
        </a>
    </div>

    <x-page-header :title="$user->exists ? 'Edit: '.$user->name : 'Create Staff User'" subtitle="CRM authentication credentials, authorization role, and office assignment." />

    <form method="POST"
          action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
          class="apple-card max-w-2xl p-6 sm:p-8 space-y-6">
        @csrf
        @if($user->exists) @method('PUT') @endif

        <div class="space-y-4">
            <h3 class="apple-subheading text-sm font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Account Profile</h3>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="name" value="Full Name *" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="name" name="name" class="mt-1.5 block w-full text-xs font-medium" :value="old('name', $user->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="email" value="Email Address *" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full text-xs font-medium" :value="old('email', $user->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="phone" value="Phone Number" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="phone" name="phone" class="mt-1.5 block w-full text-xs font-medium" :value="old('phone', $user->phone)" />
                </div>

                <div>
                    <x-input-label for="role_id" value="Assigned Role *" class="text-xs font-semibold text-slate-700" />
                    <select id="role_id" name="role_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="branch_id" value="Assigned Branch" class="text-xs font-semibold text-slate-700" />
                    <select id="branch_id" name="branch_id" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20">
                        <option value="">Headquarters</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $user->branch_id) == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="status" value="Account Status *" class="text-xs font-semibold text-slate-700" />
                    <select id="status" name="status" class="mt-1.5 block w-full rounded-xl border border-slate-200/80 bg-white/95 px-3 py-2 text-xs font-medium text-slate-700 shadow-sm focus:border-blue focus:ring-2 focus:ring-blue/20" required>
                        <option value="active" @selected(old('status', $user->status) === 'active')>Active</option>
                        <option value="suspended" @selected(old('status', $user->status) === 'suspended')>Suspended</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-100 pt-5 space-y-4">
            <h3 class="apple-subheading text-sm font-bold text-slate-900 border-b border-slate-100 pb-2 mb-4">Security Credentials</h3>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="password" :value="$user->exists ? 'Change Password (optional)' : 'Password *'" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="password" name="password" type="password" class="mt-1.5 block w-full text-xs font-medium" autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    <p class="mt-1 text-[11px] text-slate-400">At least 12 characters, mixed case, with a number.</p>
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Confirm Password" class="text-xs font-semibold text-slate-700" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                                  class="mt-1.5 block w-full text-xs font-medium" autocomplete="new-password" />
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
            <x-primary-button>{{ $user->exists ? 'Update User Record' : 'Create User Account' }}</x-primary-button>
            <x-secondary-button :href="route('admin.users.index')">Cancel</x-secondary-button>
        </div>
    </form>
</x-layouts.crm>
