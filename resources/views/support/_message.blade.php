<div class="flex items-start gap-3 {{ $mine ? 'justify-end' : '' }}">
    @unless ($mine)
        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-xs font-bold text-white">CS</div>
    @endunless

    <div class="max-w-[80%] rounded-2xl px-4 py-3 text-sm leading-6 shadow-sm {{ $mine ? 'rounded-tr-sm bg-emerald-600 text-white shadow-emerald-900/20' : 'rounded-tl-sm border border-emerald-100 bg-white text-slate-700 shadow-emerald-900/5' }}">
        <p class="m-0 whitespace-pre-line">{{ $body }}</p>
        <p class="mt-1 text-xs {{ $mine ? 'text-right text-emerald-100' : 'text-slate-400' }}">{{ $time }}</p>
    </div>

    @if ($mine)
        @if ($avatarUrl ?? null)
            <img src="{{ $avatarUrl }}" alt="Foto profil {{ $name }}" class="h-10 w-10 shrink-0 rounded-2xl object-cover">
        @else
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-slate-900 text-xs font-bold text-white">
                {{ strtoupper(mb_substr($name, 0, 1)) }}
            </div>
        @endif
    @endif
</div>
