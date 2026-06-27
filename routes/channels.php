<?php

use App\Models\Conversation;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Hanya peserta percakapan (private maupun group) yang boleh mendengarkan
// channel-nya. Mengikuti aturan yang sama dengan ConversationPolicy::view.
Broadcast::channel('conversation.{conversation}', function (User $user, Conversation $conversation) {
    if ($conversation->isGroup()) {
        return $conversation->participants()->where('users.id', $user->id)->exists();
    }

    return $conversation->user_one_id === $user->id || $conversation->user_two_id === $user->id;
});

// Channel tiket Customer Service: hanya pemilik tiket atau admin yang boleh
// mendengarkan.
Broadcast::channel('support-ticket.{ticket}', function (User $user, SupportTicket $ticket) {
    return $ticket->user_id === $user->id || $user->role === 'admin';
});
