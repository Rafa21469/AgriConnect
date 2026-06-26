<x-filament-panels::page>
    <div style="display:flex; flex-direction:column; gap:1.5rem;">
        <x-filament::section
            icon="heroicon-o-receipt-percent"
            heading="Komisi Gapoktan"
            description="Persentase komisi yang dipotong dari setiap penjualan melalui gapoktan. Berlaku global untuk seluruh gapoktan."
        >
            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
                <p style="margin:0; font-size:0.875rem;">
                    Komisi saat ini:
                    <span style="font-weight:700;">{{ rtrim(rtrim(number_format($this->getKomisiPersen(), 2, '.', ''), '0'), '.') }}%</span>
                </p>
                {{ $this->editKomisiAction }}
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
