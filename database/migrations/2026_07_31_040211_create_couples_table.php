<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couples', function (Blueprint $table) { // ← Pastikan 'couples' plural
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade')->unique();

            // Groom
            $table->string('groom_name');
            $table->string('groom_nickname')->nullable();
            $table->text('groom_parents')->nullable();
            $table->string('groom_photo')->nullable();
            $table->string('groom_instagram')->nullable();
            $table->string('groom_facebook')->nullable();
            $table->text('groom_description')->nullable();

            // Bride
            $table->string('bride_name');
            $table->string('bride_nickname')->nullable();
            $table->text('bride_parents')->nullable();
            $table->string('bride_photo')->nullable();
            $table->string('bride_instagram')->nullable();
            $table->string('bride_facebook')->nullable();
            $table->text('bride_description')->nullable();

            // Cover
            $table->string('cover_image')->nullable();
            $table->string('cover_video')->nullable();
            $table->string('cover_video_thumbnail')->nullable();

            // Description
            $table->text('description')->nullable();
            $table->text('quote')->nullable();

            // Wedding Date
            $table->date('wedding_date')->nullable();

            // Social Media
            $table->json('social_media')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couples');
    }
};
