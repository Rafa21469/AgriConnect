<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Auth\Concerns\RedirectsByRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    use RedirectsByRole;

    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        // Data dari Google (kalau user datang lewat "Daftar dengan Google").
        return view('auth.register', [
            'google' => $request->session()->get('google_register'),
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $google = $request->session()->get('google_register');

        return $google
            ? $this->storeGoogleUser($request, $google)
            : $this->storeStandardUser($request);
    }

    /**
     * Registrasi manual (email + password).
     *
     * @throws ValidationException
     */
    protected function storeStandardUser(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'string', 'in:petani,customer'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kabupaten_kota' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'desa_kelurahan' => ['nullable', 'string', 'max:100'],
            'alamat_lengkap' => ['nullable', 'string', 'max:1000'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'role' => $request->role,
            'provinsi' => $request->provinsi,
            'kabupaten_kota' => $request->kabupaten_kota,
            'kecamatan' => $request->kecamatan,
            'desa_kelurahan' => $request->desa_kelurahan,
            'alamat_lengkap' => $request->alamat_lengkap,
            'kode_pos' => $request->kode_pos,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        return redirect()->route('login')->with('status', 'Akun berhasil dibuat. Silakan login.');
    }

    /**
     * Registrasi via Google: email & identitas diambil dari session (terkunci),
     * user hanya melengkapi data lain. Tanpa password, dan langsung login.
     *
     * @param  array<string, mixed>  $google
     *
     * @throws ValidationException
     */
    protected function storeGoogleUser(Request $request, array $google): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'string', 'in:petani,customer'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kabupaten_kota' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'desa_kelurahan' => ['nullable', 'string', 'max:100'],
            'alamat_lengkap' => ['nullable', 'string', 'max:1000'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
        ]);

        // Email sudah keburu dipakai akun lain di antara redirect & submit.
        if (User::where('email', $google['email'])->exists()) {
            $request->session()->forget('google_register');

            return redirect()->route('login')->withErrors([
                'email' => 'Email Google ini sudah terdaftar. Silakan masuk.',
            ]);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $google['email'],
            'google_id' => $google['google_id'],
            'avatar' => $google['avatar'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => $validated['role'],
            'provinsi' => $validated['provinsi'] ?? null,
            'kabupaten_kota' => $validated['kabupaten_kota'] ?? null,
            'kecamatan' => $validated['kecamatan'] ?? null,
            'desa_kelurahan' => $validated['desa_kelurahan'] ?? null,
            'alamat_lengkap' => $validated['alamat_lengkap'] ?? null,
            'kode_pos' => $validated['kode_pos'] ?? null,
            'password' => null,
            // Email Google sudah terverifikasi oleh Google.
            'email_verified_at' => now(),
        ]);

        event(new Registered($user));

        $request->session()->forget('google_register');

        Auth::login($user, remember: true);

        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }
}
