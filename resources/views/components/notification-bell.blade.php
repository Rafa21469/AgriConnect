@php
    $activity = auth()->user()->recentActivity(6);
    $unreadCount = auth()->user()->unreadActivityCount();
@endphp

<details class="relative" id="notif-bell" data-user-id="{{ auth()->id() }}">
    <summary class="list-none [&::-webkit-details-marker]:hidden">
        <span {{ $attributes->merge(['class' => 'relative grid h-12 w-12 cursor-pointer place-items-center rounded-2xl transition focus:outline-none focus:ring-2']) }}>
            <span class="[&>svg]:h-5 [&>svg]:w-5">
                {!! file_get_contents(resource_path('icons/bell.svg')) !!}
            </span>
            <span
                data-notif-badge
                data-count="{{ $unreadCount }}"
                class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-xs font-bold text-white {{ $unreadCount > 0 ? '' : 'hidden' }}"
            >{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        </span>
    </summary>

    <div class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-xl bg-white text-slate-700 shadow-xl shadow-emerald-950/20 ring-1 ring-black/5">
        <div class="border-b border-emerald-100 px-4 py-3">
            <p class="text-sm font-bold text-slate-950">Notifikasi</p>
        </div>

        <div
            data-notif-empty
            class="px-4 py-6 text-center text-sm text-slate-500 {{ $activity->isEmpty() ? '' : 'hidden' }}"
        >
            Tidak ada notifikasi baru.
        </div>

        <ul data-notif-list class="max-h-80 divide-y divide-emerald-100 overflow-y-auto {{ $activity->isEmpty() ? 'hidden' : '' }}">
            @foreach ($activity as $item)
                <li>
                    <a href="{{ $item['url'] ?? '#' }}" class="flex items-start gap-3 px-4 py-3 transition hover:bg-emerald-50/60">
                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ $item['type'] === 'chat' ? 'bg-emerald-600 text-xs font-bold text-white' : 'bg-emerald-50 text-emerald-600 [&>svg]:h-[18px] [&>svg]:w-[18px]' }}">
                            @if ($item['type'] === 'chat'){{ $item['icon'] }}@else{!! $item['iconSvg'] !!}@endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-950">{{ $item['title'] }}</p>
                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $item['body'] }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-slate-400">{{ $item['time']->diffForHumans(null, true) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <a href="{{ route('notifications.index') }}" class="block border-t border-emerald-100 px-4 py-3 text-center text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
            Lihat semua notifikasi
        </a>
    </div>
</details>

<script>
    (() => {
        const bell = document.getElementById('notif-bell');
        if (!bell) {
            return;
        }

        const userId = bell.dataset.userId;
        const badge = bell.querySelector('[data-notif-badge]');
        const list = bell.querySelector('[data-notif-list]');
        const empty = bell.querySelector('[data-notif-empty]');

        function bumpBadge() {
            const next = parseInt(badge.dataset.count || '0', 10) + 1;
            badge.dataset.count = next;
            badge.textContent = next > 9 ? '9+' : next;
            badge.classList.remove('hidden');
        }

        function prependItem(notification) {
            empty?.classList.add('hidden');
            list.classList.remove('hidden');

            const li = document.createElement('li');
            li.innerHTML = `
                <a href="${notification.url ?? '#'}" class="flex items-start gap-3 px-4 py-3 transition hover:bg-emerald-50/60">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600 [&>svg]:h-[18px] [&>svg]:w-[18px]"></div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-bold text-slate-950"></p>
                        <p class="mt-0.5 truncate text-xs text-slate-500"></p>
                    </div>
                    <span class="shrink-0 text-xs text-slate-400">baru</span>
                </a>
            `;
            li.querySelector('.rounded-xl').innerHTML = notification.iconSvg ?? '';
            li.querySelector('.font-bold').textContent = notification.title ?? '';
            li.querySelector('.text-slate-500').textContent = notification.body ?? '';
            list.prepend(li);
        }

        // app.js (berisi Echo) dimuat sebagai module yang ditunda, jadi
        // window.Echo baru tersedia setelah event "load".
        window.addEventListener('load', () => {
            if (!window.Echo) {
                return;
            }

            window.Echo.private(`App.Models.User.${userId}`)
                .listen('.notification.created', (notification) => {
                    bumpBadge();
                    prependItem(notification);
                });
        });
    })();
</script>
