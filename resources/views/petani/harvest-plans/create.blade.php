<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1">
            <div class="mb-6 rounded-2xl bg-gradient-to-r from-emerald-700 via-green-600 to-emerald-500 p-6 text-white shadow-xl shadow-emerald-900/15">
                <a href="{{ route('petani.harvest-plans.index') }}" class="text-sm font-bold text-emerald-50 hover:text-white">← Kembali ke Rencana Panen</a>
                <h1 class="mt-3 text-3xl font-bold text-white">Tambah Rencana Panen</h1>
                <p class="mt-2 text-sm text-emerald-50">Daftarkan rencana hasil panen Anda agar bisa dipasarkan lebih awal.</p>
            </div>

            <form method="POST" action="{{ route('petani.harvest-plans.store') }}" enctype="multipart/form-data" class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-emerald-100 dark:bg-white">
                @include('petani.harvest-plans._form', ['submitLabel' => 'Simpan Rencana Panen'])
            </form>
            </main>
        </div>
    </div>
</x-app-layout>
