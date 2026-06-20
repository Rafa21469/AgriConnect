<?php

namespace App\Http\Controllers\Auth\Concerns;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

trait RedirectsByRole
{
    /**
     * Arahkan user ke tujuan sesuai perannya setelah berhasil masuk.
     */
    protected function redirectByRole(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect('/admin');
        }

        if ($user->isPetani()) {
            return redirect()->route('petani.dashboard');
        }

        return redirect()->route('customer.dashboard');
    }
}
