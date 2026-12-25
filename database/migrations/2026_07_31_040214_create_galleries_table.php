<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['photo', 'video']);
            $table->string('file_path');
            $table->string('thumbnail_path')->nullable();
            $table->string('caption')->nullable();
            $table->string('alt_text')->nullable();
            $table->smallInteger('order')->default(0);
            $table->boolean('is_cover')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['invitation_id', 'type', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
