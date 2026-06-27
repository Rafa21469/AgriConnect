<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Satu pesan pengumuman yang di-pin di puncak grup (mis. oleh ketua gapoktan).
            $table->foreignId('pinned_message_id')->nullable()->after('last_message_at')->constrained('messages')->nullOnDelete();
            $table->foreignId('pinned_by_id')->nullable()->after('pinned_message_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pinned_message_id');
            $table->dropConstrainedForeignId('pinned_by_id');
        });
    }
};
