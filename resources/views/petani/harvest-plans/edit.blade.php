<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
            <div class="mb-6 border-b border-slate-100 pb-5 dark:border-zinc-800">
                <a href="{{ route('petani.harvest-plans.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Rencana Panen</a>
                <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Edit Rencana Panen</h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Perbarui informasi rencana panen milik Anda.</p>
            </div>

            <form method="POST" action="{{ route('petani.harvest-plans.update', $harvestPlan) }}" enctype="multipart/form-data" class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                @method('PUT')
                @include('petani.harvest-plans._form', ['submitLabel' => 'Perbarui Rencana Panen'])
            </form>
            </main>
        </div>
    </div>
</x-app-layout>
