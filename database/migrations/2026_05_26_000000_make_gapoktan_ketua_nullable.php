<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('gapoktans')) {
            return;
        }

        $this->dropKetuaForeignKeys();

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->foreignId('ketua_id')->nullable()->change();
        });

        DB::table('gapoktans')
            ->whereNotNull('ketua_id')
            ->whereNotIn('ketua_id', DB::table('users')->select('id'))
            ->update(['ketua_id' => null]);

        if (! $this->hasKetuaForeignKey()) {
            Schema::table('gapoktans', function (Blueprint $table) {
                $table->foreign('ketua_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('gapoktans')) {
            return;
        }

        $this->dropKetuaForeignKeys();

        Schema::table('gapoktans', function (Blueprint $table) {
            $table->foreignId('ketua_id')->nullable(false)->change();
        });

        if (! $this->hasKetuaForeignKey()) {
            Schema::table('gapoktans', function (Blueprint $table) {
                $table->foreign('ketua_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }
    }

    private function dropKetuaForeignKeys(): void
    {
        foreach ($this->ketuaForeignKeyNames() as $foreignKeyName) {
            Schema::table('gapoktans', function (Blueprint $table) use ($foreignKeyName) {
                $table->dropForeign($foreignKeyName);
            });
        }
    }

    private function hasKetuaForeignKey(): bool
    {
        return $this->ketuaForeignKeyNames() !== [];
    }

    /**
     * @return array<int, string>
     */
    private function ketuaForeignKeyNames(): array
    {
        return collect(Schema::getForeignKeys('gapoktans'))
            ->filter(fn (array $foreignKey): bool => in_array('ketua_id', $foreignKey['columns'], true))
            ->pluck('name')
            ->filter()
            ->values()
            ->all();
    }
};
