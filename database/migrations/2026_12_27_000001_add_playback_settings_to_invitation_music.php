<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invitation_music', function (Blueprint $table) {
            $table->unsignedTinyInteger('volume')->nullable();
            $table->unsignedInteger('start_seconds')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('invitation_music', function (Blueprint $table) {
            $table->dropColumn(['volume', 'start_seconds']);
        });
    }
};
