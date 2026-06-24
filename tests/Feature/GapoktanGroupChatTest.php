<?php

use App\Models\Conversation;
use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\User;

function groupChatPetani(): User
{
    return User::factory()->create([
        'role' => 'petani',
        'provinsi' => 'Jawa Barat',
        'kabupaten_kota' => 'Bandung',
        'kecamatan' => 'Cileunyi',
        'desa_kelurahan' => 'Cibiru',
    ]);
}

function groupChatGapoktan(User $ketua): Gapoktan
{
    $gapoktan = Gapoktan::create([
        'ketua_id' => $ketua->id,
        'nama_gapoktan' => 'Gapoktan Chat',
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

    return $gapoktan;
}

it('opens a group conversation for an approved member and registers them as participant', function () {
    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);

    $response = $this->actingAs($ketua)->get(route('petani.gapoktan.chat', $gapoktan));

    $conversation = Conversation::where('type', Conversation::TYPE_GROUP)
        ->where('context_id', $gapoktan->id)
        ->first();

    expect($conversation)->not->toBeNull()
        ->and($conversation->context_type)->toBe(Conversation::CONTEXT_GAPOKTAN)
        ->and($conversation->participants()->where('users.id', $ketua->id)->exists())->toBeTrue();

    $response->assertRedirect(route('chat.show', $conversation));
});

it('forbids a non-member from opening the gapoktan group chat', function () {
    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);
    $outsider = groupChatPetani();

    $this->actingAs($outsider)
        ->get(route('petani.gapoktan.chat', $gapoktan))
        ->assertForbidden();
});

it('forbids a pending member from opening the gapoktan group chat', function () {
    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);
    $pending = groupChatPetani();

    $gapoktan->members()->create([
        'user_id' => $pending->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
        'status' => GapoktanMember::STATUS_PENDING,
    ]);

    $this->actingAs($pending)
        ->get(route('petani.gapoktan.chat', $gapoktan))
        ->assertForbidden();
});

it('lets members exchange messages in the group via send and poll', function () {
    $this->withoutVite();

    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);
    $member = groupChatPetani();

    $gapoktan->members()->create([
        'user_id' => $member->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
        'status' => GapoktanMember::STATUS_APPROVED,
    ]);

    $conversation = $gapoktan->ensureGroupConversation();

    $this->actingAs($ketua)
        ->post(route('chat.messages.store', $conversation), ['body' => 'Halo anggota gapoktan'])
        ->assertOk();

    $this->actingAs($member)
        ->getJson(route('chat.poll', $conversation) . '?after_id=0')
        ->assertOk()
        ->assertJsonFragment(['body' => 'Halo anggota gapoktan']);
});

it('removes a member from group participants after they leave', function () {
    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);
    $member = groupChatPetani();

    $gapoktan->members()->create([
        'user_id' => $member->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
        'status' => GapoktanMember::STATUS_APPROVED,
    ]);

    $conversation = $gapoktan->ensureGroupConversation();
    expect($conversation->participants()->where('users.id', $member->id)->exists())->toBeTrue();

    $this->actingAs($member)->delete(route('petani.gapoktan.leave', $gapoktan));

    expect($conversation->fresh()->participants()->where('users.id', $member->id)->exists())->toBeFalse();
});

it('clears the unread message badge for a group after the member opens the chat', function () {
    $this->withoutVite();

    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);
    $member = groupChatPetani();

    $gapoktan->members()->create([
        'user_id' => $member->id,
        'role' => GapoktanMember::ROLE_ANGGOTA,
        'status' => GapoktanMember::STATUS_APPROVED,
    ]);

    $conversation = $gapoktan->ensureGroupConversation();

    $this->actingAs($member)
        ->post(route('chat.messages.store', $conversation), ['body' => 'Pesan grup']);

    expect($ketua->fresh()->unreadMessagesCount())->toBe(1);

    $this->actingAs($ketua)->get(route('chat.show', $conversation))->assertOk();

    expect($ketua->fresh()->unreadMessagesCount())->toBe(0);
});

it('loads the chat index without error for a user with a group conversation', function () {
    $this->withoutVite();

    $ketua = groupChatPetani();
    $gapoktan = groupChatGapoktan($ketua);
    $gapoktan->ensureGroupConversation();

    $this->actingAs($ketua)
        ->get(route('chat.index'))
        ->assertOk()
        ->assertSee('Gapoktan Chat');
});
