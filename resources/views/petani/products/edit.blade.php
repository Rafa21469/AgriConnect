<x-app-layout>
    <div class="min-h-screen bg-slate-50 px-4 py-8 text-slate-900 dark:bg-slate-950 dark:text-slate-100 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl">
            <div class="mb-6">
                <a href="{{ route('petani.products.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-600 dark:text-emerald-300">← Kembali ke Produk</a>
                <h1 class="mt-3 text-3xl font-bold text-slate-950 dark:text-white">Edit Produk</h1>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Perbarui informasi produk milik Anda.</p>
            </div>

            <form method="POST" action="{{ route('petani.products.update', $product) }}" enctype="multipart/form-data" class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/5 dark:border-slate-800 dark:bg-slate-900">
                @method('PUT')
                @include('petani.products._form', ['submitLabel' => 'Perbarui Produk'])
            </form>
        </div>
    </div>
</x-app-layout>
