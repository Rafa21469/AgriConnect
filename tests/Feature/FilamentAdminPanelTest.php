<?php

use App\Models\User;

it('allows admins to access the filament panel resources', function () {
    $this->withoutVite();

    $admin = User::factory()->create(['role' => 'admin']);

    foreach (['/admin', '/admin/users', '/admin/products', '/admin/gapoktans', '/admin/gapoktan-members', '/admin/agrivo-ai'] as $path) {
        $this->actingAs($admin)
            ->get($path)
            ->assertOk();
    }
});

it('blocks non-admin users from the filament panel', function () {
    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)
        ->get('/admin')
        ->assertForbidden();
});
