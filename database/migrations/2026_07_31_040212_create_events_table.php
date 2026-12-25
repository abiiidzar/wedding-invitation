<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['akad', 'resepsi', 'ngunduh_mantu', 'other'])->default('other');
            $table->string('name');
            $table->text('description')->nullable(); // ← Tambahkan ini
            $table->date('date');
            $table->time('time_start'); // ← Ganti dari 'time' ke 'time_start'
            $table->time('time_end')->nullable(); // ← Tambahkan ini
            $table->string('timezone')->default('Asia/Jakarta');
            $table->text('location');
            $table->text('location_detail')->nullable(); // ← Tambahkan ini
            $table->string('maps_url')->nullable();
            $table->text('maps_embed')->nullable();
            $table->string('qr_code')->nullable();
            $table->string('qr_code_location')->nullable(); // ← Tambahkan ini
            $table->smallInteger('order')->default(0);
            $table->boolean('is_main')->default(false); // ← Tambahkan ini
            $table->timestamps();

            $table->index(['invitation_id', 'type']);
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
