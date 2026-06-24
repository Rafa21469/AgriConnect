<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gapoktan_members', function (Blueprint $table) {
            $table->string('status')->default('approved')->after('role');
            $table->index(['gapoktan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('gapoktan_members', function (Blueprint $table) {
            $table->dropIndex(['gapoktan_id', 'status']);
            $table->dropColumn('status');
        });
    }
};
