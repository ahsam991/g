<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Profile picture</h2>
        <p class="mt-1 text-sm text-gray-600">JPG, PNG or WebP, up to 3 MB. We crop it to a square.</p>
    </header>

    <div class="mt-5 flex flex-wrap items-center gap-5">
        <x-avatar :user="auth()->user()" size="h-20 w-20 text-2xl" />
        <form method="POST" action="{{ route('avatar.update') }}" enctype="multipart/form-data" class="flex flex-wrap items-end gap-3">
            @csrf
            <label class="text-sm font-medium text-gray-700">Choose a picture
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required class="mt-1 block text-sm file:mr-3 file:min-h-[44px] file:rounded-xl file:border-0 file:bg-slate-100 file:px-4 file:font-semibold">
            </label>
            <x-primary-button>Upload</x-primary-button>
        </form>
        @if(auth()->user()->avatar_path)
            <form method="POST" action="{{ route('avatar.destroy') }}">@csrf @method('DELETE')
                <button type="submit" class="min-h-[44px] text-sm font-semibold text-red-700 hover:underline">Remove</button>
            </form>
        @endif
    </div>
    <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
</section>
