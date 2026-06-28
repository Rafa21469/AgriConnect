<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5"
                  x-data="{ tab: 'anggota', reportOpen: false, reportName: '', reportAction: '' }">
                <section class="border-b border-slate-100 pb-5 dark:border-slate-100">
                    <a href="{{ route('chat.show', $conversation) }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-slate-500">← Kembali ke Grup</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-slate-900">Pengaturan Grup</h1>
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Identitas grup --}}
                <section class="mt-6 flex flex-col items-center gap-4 rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 sm:flex-row sm:items-center">
                    @php $photoUrl = $conversation->photoUrl(); @endphp
                    <div class="relative">
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="Foto grup" class="h-24 w-24 rounded-3xl object-cover">
                        @else
                            <div class="grid h-24 w-24 place-items-center rounded-3xl bg-emerald-100 text-emerald-700 [&>svg]:h-10 [&>svg]:w-10"><x-app-icon name="users.svg" /></div>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1 text-center sm:text-left">
                        <h2 class="text-xl font-bold text-slate-950">{{ $conversation->name }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $conversation->participants->count() }} anggota</p>
                        @if ($isAdmin)
                            <form method="POST" action="{{ route('chat.photo.update', $conversation) }}" enctype="multipart/form-data" class="mt-3 flex items-center justify-center gap-2 sm:justify-start">
                                @csrf
                                <input type="file" name="photo" accept="image/png,image/jpeg,image/jpg" required class="text-xs text-slate-600 file:mr-2 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-emerald-700">
                                <button type="submit" class="rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-emerald-500">Ganti Foto</button>
                            </form>
                            <p class="mt-1 text-xs text-slate-400">Nama grup mengikuti nama gapoktan dan tidak dapat diubah.</p>
                        @endif
                    </div>
                </section>

                {{-- Tab --}}
                @php
                    $tabs = ['anggota' => 'Anggota', 'media' => 'Media', 'tautan' => 'Tautan', 'dokumen' => 'Dokumen'];
                    if ($isAdmin) { $tabs['diblokir'] = 'Diblokir'; }
                @endphp
                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach ($tabs as $key => $label)
                        <button type="button" @click="tab = '{{ $key }}'"
                                class="rounded-xl px-4 py-2 text-sm font-bold transition"
                                :class="tab === '{{ $key }}' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 hover:bg-emerald-50'">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Anggota --}}
                <section x-show="tab === 'anggota'" class="mt-4 rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                    <ul class="divide-y divide-emerald-100">
                        @foreach ($conversation->participants as $member)
                            @php
                                $isMemberAdmin = (bool) $member->pivot->is_admin;
                                $isSelf = $member->id === auth()->id();
                                $avatar = $member->avatarUrl();
                            @endphp
                            <li class="flex items-center justify-between gap-3 px-5 py-4">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($avatar)
                                        <img src="{{ $avatar }}" alt="{{ $member->name }}" class="h-11 w-11 shrink-0 rounded-2xl object-cover">
                                    @else
                                        <div class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-sm font-bold text-white">{{ strtoupper(mb_substr($member->name, 0, 1)) }}</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="truncate font-bold text-slate-950">{{ $member->name }} @if ($isSelf)<span class="text-xs font-normal text-slate-400">(Anda)</span>@endif</p>
                                        <p class="truncate text-xs text-slate-500">{{ $member->email }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    @if ($isMemberAdmin)
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-bold text-amber-700">Admin</span>
                                    @endif
                                    @if ($isAdmin || ! $isSelf)
                                        <div x-data="{ open: false }" class="relative">
                                            <button type="button" @click="open = !open" @click.outside="open = false" class="grid h-8 w-8 place-items-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-700">⋮</button>
                                            <div x-show="open" x-transition x-cloak class="absolute right-0 top-9 z-10 w-44 rounded-xl border border-emerald-100 bg-white py-1 text-sm shadow-lg">
                                                @if ($isAdmin)
                                                    <form method="POST" action="{{ route('chat.members.admin', [$conversation, $member]) }}">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" class="block w-full px-4 py-2 text-left font-semibold text-slate-700 hover:bg-emerald-50">{{ $isMemberAdmin ? 'Hapus admin' : 'Jadikan admin' }}</button>
                                                    </form>
                                                    @unless ($isSelf || $isMemberAdmin)
                                                        <form method="POST" action="{{ route('chat.members.block', [$conversation, $member]) }}" data-confirm="{{ $member->name }} akan dikeluarkan dari grup chat (tetap anggota gapoktan)." data-confirm-title="Keluarkan anggota?" data-confirm-ok="Ya, keluarkan">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="block w-full px-4 py-2 text-left font-semibold text-red-600 hover:bg-red-50">Keluarkan</button>
                                                        </form>
                                                    @endunless
                                                @endif
                                                @unless ($isSelf)
                                                    <button type="button" @click="open = false; reportOpen = true; reportName = '{{ $member->name }}'; reportAction = '{{ route('chat.members.report', [$conversation, $member]) }}'" class="block w-full px-4 py-2 text-left font-semibold text-amber-700 hover:bg-amber-50">Laporkan</button>
                                                @endunless
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </section>

                {{-- Media --}}
                <section x-show="tab === 'media'" x-cloak class="mt-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10">
                    @if ($media->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada media terkirim.</p>
                    @else
                        <div class="grid grid-cols-3 gap-3 sm:grid-cols-4 md:grid-cols-6">
                            @foreach ($media as $message)
                                <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="aspect-square overflow-hidden rounded-xl bg-emerald-50">
                                    <img src="{{ $message->attachmentUrl() }}" alt="Media" class="h-full w-full object-cover transition hover:scale-105">
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Tautan --}}
                <section x-show="tab === 'tautan'" x-cloak class="mt-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10">
                    @if ($links->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada tautan terkirim.</p>
                    @else
                        <ul class="space-y-3">
                            @foreach ($links as $link)
                                <li class="rounded-xl border border-emerald-100 p-3">
                                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener" class="block truncate text-sm font-semibold text-emerald-700 hover:underline">{{ $link['url'] }}</a>
                                    <p class="mt-1 text-xs text-slate-400">oleh {{ $link['sender'] ?? 'Anggota' }} · {{ $link['at']?->diffForHumans() }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Dokumen --}}
                <section x-show="tab === 'dokumen'" x-cloak class="mt-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10">
                    @if ($docs->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada dokumen terkirim.</p>
                    @else
                        <ul class="space-y-3">
                            @foreach ($docs as $message)
                                <li class="flex items-center gap-3 rounded-xl border border-emerald-100 p-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-emerald-50 text-emerald-600 [&>svg]:h-5 [&>svg]:w-5"><x-app-icon name="file-text.svg" /></span>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="block truncate text-sm font-semibold text-slate-800 hover:underline">{{ $message->attachmentName() }}</a>
                                        <p class="text-xs text-slate-400">oleh {{ $message->sender?->name ?? 'Anggota' }} · {{ $message->created_at?->diffForHumans() }}</p>
                                    </div>
                                    <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="shrink-0 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-500">Unduh</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Diblokir (admin) --}}
                @if ($isAdmin)
                    <section x-show="tab === 'diblokir'" x-cloak class="mt-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-xl shadow-emerald-900/10">
                        @if ($conversation->blocks->isEmpty())
                            <p class="text-sm text-slate-500">Tidak ada anggota yang diblokir.</p>
                        @else
                            <ul class="divide-y divide-emerald-100">
                                @foreach ($conversation->blocks as $block)
                                    <li class="flex items-center justify-between gap-3 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate font-bold text-slate-950">{{ $block->user?->name ?? 'User' }}</p>
                                            <p class="truncate text-xs text-slate-400">Diblokir oleh {{ $block->blockedBy?->name ?? '-' }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('chat.blocks.remove', [$conversation, $block->user_id]) }}">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-emerald-300 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50">Buka blokir</button>
                                        </form>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endif

                {{-- Modal laporan --}}
                <div x-show="reportOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" @keydown.escape.window="reportOpen = false">
                    <div @click.outside="reportOpen = false" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
                        <h3 class="text-lg font-bold text-slate-950">Laporkan <span x-text="reportName"></span></h3>
                        <p class="mt-1 text-sm text-slate-500">Laporan diteruskan ke admin platform.</p>
                        <form method="POST" :action="reportAction" class="mt-4">
                            @csrf
                            <textarea name="reason" rows="4" required maxlength="1000" placeholder="Jelaskan alasan laporan..." class="w-full rounded-xl border-emerald-100 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                            <div class="mt-4 flex justify-end gap-2">
                                <button type="button" @click="reportOpen = false" class="rounded-xl px-4 py-2 text-sm font-bold text-slate-500 hover:bg-slate-50">Batal</button>
                                <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500">Kirim Laporan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
