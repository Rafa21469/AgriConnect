<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="min-w-0 flex-1">
                <section class="rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                    <h1 class="text-3xl font-bold text-white">Chat</h1>
                    <p class="mt-2 text-sm text-emerald-50">Percakapan dengan sesama anggota gapoktan dan pelanggan.</p>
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
                                    $other = $conversation->otherParticipant(auth()->user());
                                    $otherAvatarUrl = $other->avatarUrl();
                                @endphp
                                <li>
                                    <a href="{{ route('chat.show', $conversation) }}" class="flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-emerald-50/60">
                                        <div class="flex min-w-0 items-center gap-3">
                                            @if ($otherAvatarUrl)
                                                <img src="{{ $otherAvatarUrl }}" alt="Foto profil {{ $other->name }}" class="h-11 w-11 shrink-0 rounded-2xl object-cover">
                                            @else
                                                <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-sm font-bold text-white">
                                                    {{ strtoupper(mb_substr($other->name, 0, 1)) }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-950">{{ $other->name }}</p>
                                                <p class="mt-1 truncate text-sm text-slate-500">
                                                    {{ $conversation->latestMessage?->body ?? 'Belum ada pesan' }}
                                                </p>
                                            </div>
                                        </div>
                                        <span class="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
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
                                        </span>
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
