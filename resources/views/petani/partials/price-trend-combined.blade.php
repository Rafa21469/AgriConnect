{{--
    Line chart gabungan (tanpa dependency): semua kategori dalam satu chart.
    Sumbu X = bulan (waktu), sumbu Y = harga median per kg (skala bersama).
    Tiap kategori = satu garis berwarna. Variabel: $trends (array/collection of trend).
--}}
@php
    $trends = collect($trends)->values();
    $months = $trends->first()['points'] ?? [];
    $n = max(count($months), 1);

    // Skala Y bersama (mulai dari 0) dengan batas atas "bulat".
    $allMedians = $trends->flatMap(fn ($t) => collect($t['points'])->pluck('median')->filter())->values();
    $rawMax = (float) ($allMedians->max() ?: 1);
    $magnitude = pow(10, floor(log10($rawMax)));
    $half = $magnitude / 2;
    $niceMax = max((float) (ceil($rawMax / $half) * $half), 1);

    $W = 680; $H = 210;
    $padL = 64; $padR = 16; $padT = 14; $padB = 34;
    $plotW = $W - $padL - $padR;
    $plotH = $H - $padT - $padB;
    $xStep = $n > 1 ? $plotW / ($n - 1) : 0;

    $xAt = fn ($i) => $n > 1 ? $padL + $i * $xStep : $padL + $plotW / 2;
    $yAt = fn ($v) => $padT + (1 - $v / $niceMax) * $plotH;
    $baseY = $padT + $plotH;

    $tickCount = 4;

    // Palet warna yang terbaca di light & dark mode.
    $palette = ['#059669', '#2563eb', '#d97706', '#e11d48', '#7c3aed', '#0891b2', '#ea580c', '#475569'];

    // Kurva halus Catmull-Rom -> cubic Bezier.
    $buildPath = function (array $pts) {
        $cnt = count($pts);
        if ($cnt < 2) {
            return '';
        }
        $t = 0.18;
        $d = 'M ' . $pts[0]['x'] . ' ' . $pts[0]['y'];
        for ($i = 0; $i < $cnt - 1; $i++) {
            $p0 = $pts[$i - 1] ?? $pts[$i];
            $p1 = $pts[$i];
            $p2 = $pts[$i + 1];
            $p3 = $pts[$i + 2] ?? $p2;
            $c1x = $p1['x'] + ($p2['x'] - $p0['x']) * $t;
            $c1y = $p1['y'] + ($p2['y'] - $p0['y']) * $t;
            $c2x = $p2['x'] - ($p3['x'] - $p1['x']) * $t;
            $c2y = $p2['y'] - ($p3['y'] - $p1['y']) * $t;
            $d .= ' C ' . round($c1x, 2) . ' ' . round($c1y, 2)
                . ' ' . round($c2x, 2) . ' ' . round($c2y, 2)
                . ' ' . $p2['x'] . ' ' . $p2['y'];
        }
        return $d;
    };

    // Siapkan setiap seri (garis + titik).
    $series = [];
    foreach ($trends as $idx => $trend) {
        $coords = [];
        foreach ($trend['points'] as $i => $p) {
            if ($p['median'] === null) {
                continue;
            }
            $coords[] = [
                'x' => round($xAt($i), 2),
                'y' => round($yAt($p['median']), 2),
                'label' => $p['label'],
                'median' => $p['median'],
                'sample' => $p['sample'],
            ];
        }
        $series[] = [
            'color' => $palette[$idx % count($palette)],
            'label' => $trend['label'],
            'current' => $trend['current'],
            'path' => $buildPath($coords),
            'points' => $coords,
        ];
    }
@endphp

<div class="mt-6">
    <div class="mx-auto max-w-2xl text-slate-500 dark:text-zinc-400">
        <svg viewBox="0 0 {{ $W }} {{ $H }}" class="block w-full" role="img" aria-label="Tren harga pasar semua kategori">
            {{-- Gridline horizontal + label sumbu Y --}}
            @for ($t = 0; $t <= $tickCount; $t++)
                @php
                    $val = $niceMax * ($t / $tickCount);
                    $gy = round($yAt($val), 2);
                @endphp
                <line x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $W - $padR }}" y2="{{ $gy }}"
                      stroke="currentColor" stroke-opacity="0.12" stroke-width="1" />
                <text x="{{ $padL - 8 }}" y="{{ $gy + 3 }}" text-anchor="end"
                      fill="currentColor" font-size="10">{{ number_format($val, 0, ',', '.') }}</text>
            @endfor

            {{-- Label sumbu X (bulan) --}}
            @foreach ($months as $i => $m)
                <text x="{{ round($xAt($i), 2) }}" y="{{ $baseY + 16 }}" text-anchor="middle"
                      fill="currentColor" font-size="10">{{ $m['label'] }}</text>
            @endforeach

            {{-- Garis tiap kategori --}}
            @foreach ($series as $s)
                @if ($s['path'] !== '')
                    <path d="{{ $s['path'] }}" fill="none" stroke="{{ $s['color'] }}"
                          stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                @endif
                @foreach ($s['points'] as $pt)
                    <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="{{ count($s['points']) === 1 ? 4 : 3 }}"
                            fill="{{ $s['color'] }}" stroke="white" stroke-width="1.5">
                        <title>{{ $s['label'] }} — {{ $pt['label'] }}: Rp{{ number_format($pt['median'], 0, ',', '.') }}/kg ({{ $pt['sample'] }} transaksi)</title>
                    </circle>
                @endforeach
            @endforeach
        </svg>
    </div>

    {{-- Legend --}}
    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2">
        @foreach ($series as $s)
            <div class="flex items-center gap-2">
                <span class="inline-block h-2.5 w-4 rounded-full" style="background-color: {{ $s['color'] }}"></span>
                <span class="text-xs font-semibold text-slate-700 dark:text-zinc-300">{{ $s['label'] }}</span>
                <span class="text-xs text-slate-400 dark:text-zinc-500">Rp{{ number_format($s['current'], 0, ',', '.') }}/kg</span>
            </div>
        @endforeach
    </div>
</div>
