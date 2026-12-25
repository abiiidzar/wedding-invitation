<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_music', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            // Perbaiki: reference ke 'musics' bukan 'music'
            $table->foreignId('music_id')->constrained('musics')->onDelete('cascade');
            $table->smallInteger('order')->default(0);
            $table->boolean('is_autoplay')->default(true);
            $table->timestamps();

            $table->unique(['invitation_id', 'music_id']);
            $table->index(['invitation_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_music');
    }
};
