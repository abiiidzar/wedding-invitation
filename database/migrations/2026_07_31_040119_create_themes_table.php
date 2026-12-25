<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('primary_color')->default('#D4AF37');
            $table->string('secondary_color')->default('#800000');
            $table->string('accent_color')->default('#F5E6CC');
            $table->string('background_color')->default('#1a0a0a');
            $table->string('font_family')->default('Playfair Display, serif');
            $table->enum('background_type', ['image', 'video', 'gradient'])->default('gradient');
            $table->text('background_value')->nullable();
            $table->string('cover_style')->default('classic');
            $table->string('animation_set')->default('elegant');
            $table->string('preview_image')->nullable();
            $table->json('custom_css')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_premium')->default(false);
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->index('slug');
            $table->index(['is_active', 'is_premium']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('themes');
    }
};
