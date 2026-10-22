<x-layouts.crm title="Account Settings">
    <x-page-header title="Account & Security" subtitle="Manage your administrator credentials, email notifications, and active session password." />

    <div class="space-y-6 max-w-3xl">
        <div class="apple-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="apple-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="apple-card p-6 sm:p-8 border-rose-200/80 bg-rose-50/20">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-layouts.crm>
