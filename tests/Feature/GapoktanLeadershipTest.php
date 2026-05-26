<?php

use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\User;

it('promotes the oldest valid member when the gapoktan leader user is deleted', function () {
    $ketua = User::factory()->create(['role' => 'petani']);
    $firstMember = User::factory()->create(['role' => 'petani']);
    $secondMember = User::factory()->create(['role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Makmur',
        'deskripsi' => 'Komunitas tani',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cileunyi',
        'desa' => 'Cibiru',
    ]);

    $gapoktan->members()->create([
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $firstMembership = $gapoktan->members()->create([
        'user_id' => $firstMember->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
    ]);

    $gapoktan->members()->create([
        'user_id' => $secondMember->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
    ]);

    $ketua->delete();

    $promoted = $gapoktan->fresh()->ensureKetua();

    expect($promoted->user_id)->toBe($firstMember->id)
        ->and($gapoktan->fresh()->ketua_id)->toBe($firstMember->id)
        ->and($firstMembership->fresh()->role)->toBe(GapoktanMember::ROLE_KETUA);
});

it('repairs missing gapoktan leadership before showing the detail page', function () {
    $this->withoutVite();

    $ketua = User::factory()->create(['role' => 'petani']);
    $member = User::factory()->create(['name' => 'Anggota Baru', 'role' => 'petani']);
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Makmur',
        'deskripsi' => 'Komunitas tani',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cileunyi',
        'desa' => 'Cibiru',
    ]);

    $gapoktan->members()->create([
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    $gapoktan->members()->create([
        'user_id' => $member->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
    ]);

    $ketua->delete();

    $this->actingAs($member)
        ->get(route('petani.gapoktan.show', $gapoktan))
        ->assertOk()
        ->assertSee('Anggota Baru');

    expect($gapoktan->fresh()->ketua_id)->toBe($member->id);
});
