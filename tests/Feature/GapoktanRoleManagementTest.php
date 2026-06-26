<?php

use App\Models\AppNotification;
use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\User;

function makeRoleGapoktanWithKetua(): array
{
    $ketua = User::factory()->create(['role' => 'petani']);

    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Jabatan',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cimenyan',
        'desa' => 'Ciburial',
    ]);

    GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
    ]);

    return [$ketua, $gapoktan];
}

function addRoleAnggota(Gapoktan $gapoktan): GapoktanMember
{
    $user = User::factory()->create(['role' => 'petani']);

    return GapoktanMember::create([
        'gapoktan_id' => $gapoktan->id,
        'user_id' => $user->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
    ]);
}

it('lets the ketua appoint a member as bendahara who can then open finance', function () {
    $this->withoutVite();
    [$ketua, $gapoktan] = makeRoleGapoktanWithKetua();
    $member = addRoleAnggota($gapoktan);

    $this->actingAs($ketua)
        ->patch(route('petani.gapoktan.members.role', [$gapoktan, $member]), ['role' => 'bendahara'])
        ->assertRedirect();

    expect($member->fresh()->role)->toBe(GapoktanMember::ROLE_BENDAHARA);

    // Anggota menerima notifikasi perubahan jabatan.
    $this->assertDatabaseHas('app_notifications', [
        'user_id' => $member->user_id,
        'type' => AppNotification::TYPE_GAPOKTAN_ROLE_CHANGED,
    ]);

    // Bendahara kini berhak membuka halaman keuangan.
    $this->actingAs($member->user)
        ->get(route('petani.gapoktan.finance', $gapoktan))
        ->assertOk();
});

it('enforces a single bendahara by demoting the previous holder', function () {
    [$ketua, $gapoktan] = makeRoleGapoktanWithKetua();
    $first = addRoleAnggota($gapoktan);
    $second = addRoleAnggota($gapoktan);

    $this->actingAs($ketua)->patch(route('petani.gapoktan.members.role', [$gapoktan, $first]), ['role' => 'bendahara']);
    $this->actingAs($ketua)->patch(route('petani.gapoktan.members.role', [$gapoktan, $second]), ['role' => 'bendahara']);

    expect($first->fresh()->role)->toBe(GapoktanMember::ROLE_ANGGOTA)
        ->and($second->fresh()->role)->toBe(GapoktanMember::ROLE_BENDAHARA);
});

it('forbids non-ketua members from assigning roles', function () {
    [$ketua, $gapoktan] = makeRoleGapoktanWithKetua();
    $member = addRoleAnggota($gapoktan);
    $other = addRoleAnggota($gapoktan);

    $this->actingAs($other->user)
        ->patch(route('petani.gapoktan.members.role', [$gapoktan, $member]), ['role' => 'bendahara'])
        ->assertForbidden();

    expect($member->fresh()->role)->toBe(GapoktanMember::ROLE_ANGGOTA);
});

it('transfers leadership to a chosen member and demotes the old ketua to anggota', function () {
    [$ketua, $gapoktan] = makeRoleGapoktanWithKetua();
    $member = addRoleAnggota($gapoktan);

    $this->actingAs($ketua)
        ->patch(route('petani.gapoktan.transfer', $gapoktan), ['member_id' => $member->id])
        ->assertRedirect();

    $this->assertDatabaseHas('app_notifications', [
        'user_id' => $member->user_id,
        'type' => AppNotification::TYPE_GAPOKTAN_ROLE_CHANGED,
    ]);

    expect($member->fresh()->role)->toBe(GapoktanMember::ROLE_KETUA)
        ->and($gapoktan->fresh()->ketua_id)->toBe($member->user_id)
        ->and(GapoktanMember::where('gapoktan_id', $gapoktan->id)->where('user_id', $ketua->id)->first()->role)
        ->toBe(GapoktanMember::ROLE_ANGGOTA);
});
