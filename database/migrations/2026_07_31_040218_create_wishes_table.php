<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guest_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('guest_name');
            $table->text('message');
            $table->string('emoji')->nullable();
            $table->integer('likes')->default(0);
            $table->boolean('is_hidden')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['invitation_id', 'is_hidden']);
            $table->index(['invitation_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
    }
};
