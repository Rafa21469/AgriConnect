<?php

use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\User;

function makeGapoktanWithKetua(): array
{
    $ketua = User::factory()->create([
        'role' => 'petani',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cileunyi',
        'desa_kelurahan' => 'Cibiru',
    ]);

    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Approval',
        'deskripsi' => 'Komunitas tani',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cileunyi',
        'desa' => 'Cibiru',
    ]);

    $gapoktan->members()->create([
        'user_id' => $ketua->id,
        'role' => GapoktanMember::ROLE_KETUA,
        'status' => GapoktanMember::STATUS_APPROVED,
    ]);

    return [$gapoktan, $ketua];
}

function makeApplicant(): User
{
    return User::factory()->create([
        'role' => 'petani',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cileunyi',
        'desa_kelurahan' => 'Cibiru',
    ]);
}

it('creates a pending membership when a petani requests to join, not an active member', function () {
    [$gapoktan, $ketua] = makeGapoktanWithKetua();
    $applicant = makeApplicant();

    $this->actingAs($applicant)
        ->post(route('petani.gapoktan.join', $gapoktan))
        ->assertRedirect(route('petani.gapoktan.index'));

    $member = $gapoktan->members()->where('user_id', $applicant->id)->first();

    expect($member->status)->toBe(GapoktanMember::STATUS_PENDING);

    $this->actingAs($applicant)
        ->get(route('petani.gapoktan.show', $gapoktan))
        ->assertForbidden();
});

it('allows the ketua to approve a pending join request', function () {
    [$gapoktan, $ketua] = makeGapoktanWithKetua();
    $applicant = makeApplicant();

    $this->actingAs($applicant)->post(route('petani.gapoktan.join', $gapoktan));
    $member = $gapoktan->members()->where('user_id', $applicant->id)->first();

    $this->actingAs($ketua)
        ->patch(route('petani.gapoktan.members.approve', [$gapoktan, $member]))
        ->assertRedirect();

    expect($member->fresh()->status)->toBe(GapoktanMember::STATUS_APPROVED);

    $this->actingAs($applicant)
        ->get(route('petani.gapoktan.show', $gapoktan))
        ->assertOk();
});

it('allows the ketua to reject a pending join request and lets the applicant request again', function () {
    [$gapoktan, $ketua] = makeGapoktanWithKetua();
    $applicant = makeApplicant();

    $this->actingAs($applicant)->post(route('petani.gapoktan.join', $gapoktan));
    $member = $gapoktan->members()->where('user_id', $applicant->id)->first();

    $this->actingAs($ketua)
        ->delete(route('petani.gapoktan.members.reject', [$gapoktan, $member]))
        ->assertRedirect();

    expect($gapoktan->members()->where('user_id', $applicant->id)->exists())->toBeFalse();

    $this->actingAs($applicant)
        ->post(route('petani.gapoktan.join', $gapoktan))
        ->assertRedirect(route('petani.gapoktan.index'));

    expect($gapoktan->members()->where('user_id', $applicant->id)->first()->status)
        ->toBe(GapoktanMember::STATUS_PENDING);
});

it('forbids a non-ketua member from approving or rejecting join requests', function () {
    [$gapoktan, $ketua] = makeGapoktanWithKetua();
    $applicant = makeApplicant();
    $otherMember = makeApplicant();

    $gapoktan->members()->create([
        'user_id' => $otherMember->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
        'status' => GapoktanMember::STATUS_APPROVED,
    ]);

    $this->actingAs($applicant)->post(route('petani.gapoktan.join', $gapoktan));
    $member = $gapoktan->members()->where('user_id', $applicant->id)->first();

    $this->actingAs($otherMember)
        ->patch(route('petani.gapoktan.members.approve', [$gapoktan, $member]))
        ->assertForbidden();

    $this->actingAs($otherMember)
        ->delete(route('petani.gapoktan.members.reject', [$gapoktan, $member]))
        ->assertForbidden();
});

it('excludes pending members when promoting a new ketua', function () {
    [$gapoktan, $ketua] = makeGapoktanWithKetua();
    $pendingApplicant = makeApplicant();

    $gapoktan->members()->create([
        'user_id' => $pendingApplicant->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
        'status' => GapoktanMember::STATUS_PENDING,
    ]);

    $ketua->delete();

    $promoted = $gapoktan->fresh()->ensureKetua();

    expect($promoted)->toBeNull()
        ->and($gapoktan->fresh()->ketua_id)->toBeNull();
});
