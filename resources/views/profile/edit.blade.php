{{-- Students see their account inside the portal; staff inside the CRM. --}}
<x-dynamic-component :component="auth()->user()->isStudent() ? 'layouts.portal' : 'layouts.crm'" title="My account">
    <x-page-header title="My account" subtitle="Your picture, name, email and password." />

    <div class="space-y-6 max-w-3xl">
        <div class="apple-card p-6 sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-avatar-form')
            </div>
        </div>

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

        @if(auth()->user()->isStudent())
            <div class="apple-card p-6 sm:p-8">
                <h2 class="text-lg font-medium text-gray-900">Delete my data</h2>
                <p class="mt-1 text-sm text-gray-600">To have your account and data deleted, send a request from the <a href="{{ route('portal.privacy') }}" class="font-semibold underline">Privacy page</a>. We keep invoices in anonymised form, as the law requires.</p>
            </div>
        @else
            <div class="apple-card p-6 sm:p-8 border-rose-200/80 bg-rose-50/20">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        @endif
    </div>
</x-dynamic-component>
