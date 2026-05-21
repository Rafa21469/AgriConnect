<section>
    <header>
        <h2 class="text-lg font-bold text-slate-950 dark:text-slate-950">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-slate-700 dark:text-slate-700" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full rounded-xl border-emerald-100 bg-white text-slate-900 focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-100 dark:bg-white dark:text-slate-900 dark:focus:border-emerald-500 dark:focus:ring-emerald-500" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-slate-800 dark:text-slate-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-emerald-700 dark:text-emerald-700 hover:text-emerald-600 dark:hover:text-emerald-600 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-emerald-600 dark:text-emerald-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button class="rounded-xl bg-emerald-600 text-white hover:bg-emerald-500 focus:bg-emerald-500 active:bg-emerald-700 focus:ring-emerald-500 dark:bg-emerald-600 dark:text-white dark:hover:bg-emerald-500 dark:focus:bg-emerald-500 dark:active:bg-emerald-700">{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-bold text-emerald-700 dark:text-emerald-700"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
