<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                @include('agrivo.chatbot', [
                    'panelLabel' => 'Marketplace Customer',
                    'backRoute' => route('customer.dashboard'),
                    'backLabel' => '← Kembali ke Beranda',
                ])
            </main>
        </div>
    </div>
</x-app-layout>
