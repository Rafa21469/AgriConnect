<div style="max-height:380px; overflow-y:auto; display:flex; flex-direction:column; gap:12px; padding:6px 2px;">
    @forelse ($messages as $message)
        @php
            $admin = $message->is_admin;
            $avatarUrl = $message->sender->avatarUrl();
        @endphp
        <div style="display:flex; gap:10px; align-items:flex-start; {{ $admin ? 'flex-direction:row-reverse;' : '' }}">
            @if ($admin)
                <div style="display:grid; place-items:center; width:34px; height:34px; flex-shrink:0; border-radius:10px; font-size:11px; font-weight:800; color:#fff; background:#0f172a;">
                    CS
                </div>
            @elseif ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="Foto profil {{ $message->sender->name }}" style="width:34px; height:34px; flex-shrink:0; border-radius:10px; object-fit:cover;">
            @else
                <div style="display:grid; place-items:center; width:34px; height:34px; flex-shrink:0; border-radius:10px; font-size:11px; font-weight:800; color:#fff; background:#059669;">
                    {{ strtoupper(mb_substr($message->sender->name, 0, 1)) }}
                </div>
            @endif
            <div style="max-width:78%; padding:10px 13px; border-radius:12px; font-size:13px; line-height:1.5; {{ $admin ? 'background:#059669; color:#fff; border-top-right-radius:4px;' : 'background:#f1f5f9; color:#334155; border-top-left-radius:4px;' }}">
                <div style="font-size:11px; font-weight:700; opacity:0.75; margin-bottom:3px;">{{ $admin ? 'Admin' : $message->sender->name }}</div>
                <div style="white-space:pre-line;">{{ $message->body }}</div>
                <div style="font-size:10px; opacity:0.7; margin-top:4px;">{{ $message->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>
    @empty
        <p style="text-align:center; color:#64748b; font-size:13px; padding:20px;">Belum ada pesan pada tiket ini.</p>
    @endforelse
</div>
