<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Inline REFERENCES avoids rebuilding SQLite's populated parent table and losing CHECK constraints.
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('ALTER TABLE invitations ADD COLUMN managed_by INTEGER REFERENCES users(id) ON DELETE SET NULL');
        }

        Schema::table('invitations', function (Blueprint $table) {
            $table->enum('service_type', ['self_service', 'full_service'])->nullable();
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreignId('managed_by')->nullable();
            }
            $table->index('managed_by');
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('managed_by')->references('id')->on('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (DB::table('invitations')->whereNotNull('service_type')->orWhereNotNull('managed_by')->exists()) {
            throw new RuntimeException('Rollback dibatalkan karena layanan atau pengelola undangan masih terisi.');
        }

        Schema::table('invitations', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['managed_by']);
            }
            $table->dropIndex(['managed_by']);
            $table->dropColumn(['managed_by', 'service_type']);
        });
    }
};
