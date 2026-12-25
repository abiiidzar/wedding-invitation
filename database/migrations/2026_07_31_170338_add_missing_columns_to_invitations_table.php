<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dateTime('published_at')->nullable()->after('is_paid');
            $table->dateTime('expired_at')->nullable()->after('published_at');
            $table->integer('max_guests')->default(500)->after('expired_at');
        });
    }

    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['published_at', 'expired_at', 'max_guests']);
        });
    }
};
