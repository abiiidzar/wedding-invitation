<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin', 'editor', 'customer'])->default('admin')->change();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->where('role', 'customer')->exists()) {
            throw new RuntimeException('Rollback dibatalkan karena masih ada akun pelanggan.');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['super_admin', 'admin', 'editor'])->default('admin')->change();
        });
    }
};
