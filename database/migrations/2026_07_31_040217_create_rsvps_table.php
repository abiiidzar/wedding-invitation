<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rsvps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->constrained()->onDelete('cascade')->unique();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->enum('attendance', ['hadir', 'tidak_hadir', 'maybe'])->default('hadir');
            $table->integer('guest_count')->default(1);
            $table->text('message')->nullable();
            $table->text('dietary_restrictions')->nullable();
            $table->text('special_requests')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['invitation_id', 'attendance']);
            $table->index('guest_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rsvps');
    }
};
