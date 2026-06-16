<x-app-layout>
    <div class="min-h-screen bg-white text-slate-900 dark:bg-white dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:px-8">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1">
                @include('agrivo.chatbot', [
                    'panelLabel' => 'Marketplace Customer',
                    'backRoute' => route('customer.dashboard'),
                    'backLabel' => '← Kembali ke Beranda',
                ])
            </main>
        </div>
    </div>
</x-app-layout>
