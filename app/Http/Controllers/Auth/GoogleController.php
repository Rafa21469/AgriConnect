<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsByRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class GoogleController extends Controller
{
    use RedirectsByRole;

    /**
     * Alihkan user ke halaman persetujuan Google.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Tangani callback dari Google.
     *
     * - Kalau akunnya sudah ada: langsung login, lalu diarahkan sesuai role.
     * - Kalau belum ada: data Google disimpan ke session dan user diarahkan
     *   ke halaman register untuk melengkapi data (email & password terkunci).
     */
    public function callback(): RedirectResponse
    {
        // User menekan "Cancel" atau menolak izin: Google mengirim ?error=...
        // tanpa parameter `code`, jadi jangan lanjut menukar token.
        if (request()->has('error') || ! request()->has('code')) {
            return redirect()->route('login')
                ->with('google_status', 'Login dengan Google dibatalkan. Silakan coba lagi.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException) {
            return redirect()->route('login')->withErrors([
                'email' => 'Sesi login Google kedaluwarsa. Silakan coba lagi.',
            ]);
        }

        // Cocokkan berdasarkan google_id, lalu fallback ke email.
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            // Tautkan google_id bila akun ini awalnya dibuat manual.
            if (! $user->google_id) {
                $user->forceFill([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $user->avatar ?: $googleUser->getAvatar(),
                ])->save();
            }

            Auth::login($user, remember: true);

            request()->session()->regenerate();

            return $this->redirectByRole($user);
        }

        // Akun belum ada: simpan data Google untuk diisi di halaman register.
        request()->session()->put('google_register', [
            'google_id' => $googleUser->getId(),
            'name' => $googleUser->getName(),
            'email' => $googleUser->getEmail(),
            'avatar' => $googleUser->getAvatar(),
        ]);

        return redirect()->route('register');
    }
}
