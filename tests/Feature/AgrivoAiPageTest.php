<?php

use App\Models\User;

it('shows agrivo ai page for petani users', function () {
    $this->withoutVite();

    $petani = User::factory()->create(['role' => 'petani']);

    $this->actingAs($petani)
        ->get('/petani/agrivo-ai')
        ->assertOk()
        ->assertSee('Agrivo AI');
});

it('shows agrivo ai page for customer users', function () {
    $this->withoutVite();

    $customer = User::factory()->create(['role' => 'customer']);

    $this->actingAs($customer)
        ->get('/customer/agrivo-ai')
        ->assertOk()
        ->assertSee('Agrivo AI');
});
