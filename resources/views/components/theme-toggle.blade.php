<div
    x-data="{
        theme: localStorage.getItem('theme') || 'system',
        mq: window.matchMedia('(prefers-color-scheme: dark)'),
        apply() {
            const dark = this.theme === 'dark' || (this.theme === 'system' && this.mq.matches);
            document.documentElement.classList.toggle('dark', dark);
        },
        set(value) {
            this.theme = value;
            localStorage.setItem('theme', value);
            this.apply();
        },
    }"
    x-init="apply(); mq.addEventListener('change', () => apply())"
    class="border-t border-slate-100 px-3 py-2"
>
    <p class="px-1 pb-1 text-[11px] font-bold uppercase tracking-wide text-slate-400">Tema</p>
    <div class="grid grid-cols-3 gap-1">
        <button type="button" @click="set('light')" title="Terang"
                :class="theme === 'light' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-emerald-50'"
                class="flex flex-col items-center gap-1 rounded-lg px-2 py-2 text-[11px] font-bold transition">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
            Terang
        </button>
        <button type="button" @click="set('dark')" title="Gelap"
                :class="theme === 'dark' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-emerald-50'"
                class="flex flex-col items-center gap-1 rounded-lg px-2 py-2 text-[11px] font-bold transition">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
            </svg>
            Gelap
        </button>
        <button type="button" @click="set('system')" title="Sistem"
                :class="theme === 'system' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-emerald-50'"
                class="flex flex-col items-center gap-1 rounded-lg px-2 py-2 text-[11px] font-bold transition">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
            </svg>
            Sistem
        </button>
    </div>
</div>
