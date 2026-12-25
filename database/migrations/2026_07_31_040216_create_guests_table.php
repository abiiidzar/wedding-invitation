<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('nickname')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->enum('category', ['keluarga', 'teman', 'rekan_kerja', 'vip', 'lainnya'])->default('teman');
            $table->enum('relation', ['family', 'friend', 'colleague', 'vip', 'other'])->default('friend');
            $table->text('notes')->nullable();
            $table->char('token', 64)->unique();
            $table->string('qr_code')->nullable();
            $table->enum('status', ['unopened', 'opened', 'rsvped', 'checked_in'])->default('unopened');
            $table->dateTime('opened_at')->nullable();
            $table->dateTime('rsvped_at')->nullable();
            $table->dateTime('checked_in_at')->nullable();
            $table->boolean('is_sent')->default(false);
            $table->dateTime('sent_at')->nullable();
            $table->integer('total_views')->default(0);
            $table->timestamps();

            // Indexes
            $table->index(['invitation_id', 'token']);
            $table->index('token');
            $table->index('status');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
