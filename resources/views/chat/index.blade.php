<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-slate-100">
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-900">Chat</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Percakapan dengan sesama anggota gapoktan dan pelanggan.</p>
                </section>

                <section class="mt-6 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                    @if ($conversations->isEmpty())
                        <div class="p-6 text-sm text-slate-500">
                            Belum ada percakapan. Mulai chat dari halaman Gapoktan (anggota) atau halaman Pesanan (penjual).
                        </div>
                    @else
                        <ul class="divide-y divide-emerald-100">
                            @foreach ($conversations as $conversation)
                                @php
                                    $isGroup = $conversation->isGroup();
                                    $other = $isGroup ? null : $conversation->otherParticipant(auth()->user());
                                    $title = $isGroup ? $conversation->name : $other->name;
                                    $avatarUrl = $isGroup ? $conversation->photoUrl() : $other->avatarUrl();
                                    $unread = $conversation->unread_count ?? 0;
                                @endphp
                                <li>
                                    <a href="{{ route('chat.show', $conversation) }}" class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-emerald-50/60">
                                        <div class="flex min-w-0 items-center gap-3">
                                            @if ($avatarUrl)
                                                <img src="{{ $avatarUrl }}" alt="Foto profil {{ $title }}" class="h-11 w-11 shrink-0 rounded-2xl object-cover">
                                            @elseif ($isGroup)
                                                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-emerald-100 text-emerald-700 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="users.svg" /></div>
                                            @else
                                                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-sm font-bold text-white">
                                                    {{ strtoupper(mb_substr($title, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-950">{{ $title }}</p>
                                                <p class="mt-1 truncate text-sm {{ $unread > 0 ? 'font-semibold text-slate-900' : 'text-slate-500' }}">
                                                    {{ $conversation->latestMessage?->body ?? 'Belum ada pesan' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex shrink-0 items-center gap-2">
                                        @if ($unread > 0)
                                            <span class="grid h-6 min-w-6 place-items-center rounded-full bg-emerald-600 px-1.5 text-xs font-bold text-white">{{ $unread > 99 ? '99+' : $unread }}</span>
                                        @endif
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                                            @if ($isGroup)
                                                Grup · {{ $conversation->participants_count }} anggota
                                            @else
                                                @switch($conversation->context_type)
                                                    @case(\App\Models\Conversation::CONTEXT_GAPOKTAN)
                                                        Gapoktan
                                                        @break
                                                    @case(\App\Models\Conversation::CONTEXT_ORDER)
                                                        Pesanan
                                                        @break
                                                    @default
                                                        Tanya Produk
                                                @endswitch
                                            @endif
                                        </span>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
