@php($unread = auth()->user()->unreadNotifications()->count())
@php($recent = auth()->user()->notifications()->latest()->limit(8)->get())
<div x-data="{ open: false }" class="relative" @click.outside="open = false" @keydown.escape="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true"
            aria-label="Notifications{{ $unread ? ', '.$unread.' unread' : '' }}"
            class="relative grid min-h-[44px] min-w-[44px] place-items-center rounded-xl border border-slate-200/80 bg-white/80 text-slate-700 shadow-sm hover:bg-white">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
        @if($unread)
            <span class="absolute -right-1 -top-1 min-w-[20px] rounded-full bg-red-700 px-1.5 text-center text-[11px] font-bold leading-5 text-white">{{ $unread > 9 ? '9+' : $unread }}</span>
        @endif
    </button>
    <div x-show="open" x-cloak class="absolute right-0 z-50 mt-2 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <span class="text-sm font-semibold text-slate-900">Notifications</span>
            @if($unread)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-blue hover:underline">Mark all read</button>
                </form>
            @endif
        </div>
        <ul class="max-h-96 divide-y divide-slate-100 overflow-y-auto">
            @forelse($recent as $item)
                <li>
                    <a href="{{ route('notifications.open', $item->id) }}" class="block px-4 py-3 hover:bg-slate-50 {{ $item->read_at ? '' : 'bg-amber-50/60' }}">
                        <span class="block text-sm font-semibold text-slate-900">{{ $item->data['title'] ?? 'Notification' }}</span>
                        <span class="block break-words text-xs text-slate-600">{{ $item->data['body'] ?? '' }}</span>
                        <span class="mt-1 block text-[11px] text-slate-500">{{ $item->created_at->diffForHumans() }}</span>
                    </a>
                </li>
            @empty
                <li class="px-4 py-6 text-center text-sm text-slate-600">You're all caught up.</li>
            @endforelse
        </ul>
    </div>
</div>
