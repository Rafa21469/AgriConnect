<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            // Pesan sistem (mis. "X bergabung") tidak punya pengirim manusia.
            $table->foreignId('sender_id')->nullable()->change();
            $table->string('type', 20)->default('user')->after('sender_id');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->foreignId('sender_id')->nullable(false)->change();
        });
    }
};
