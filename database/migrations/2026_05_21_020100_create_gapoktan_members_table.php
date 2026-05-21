<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('gapoktan_members')) {
            return;
        }

        Schema::create('gapoktan_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gapoktan_id')->constrained('gapoktans')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('anggota');
            $table->timestamps();

            $table->unique(['gapoktan_id', 'user_id']);
            $table->index(['user_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gapoktan_members');
    }
};
