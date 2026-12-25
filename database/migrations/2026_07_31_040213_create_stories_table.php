<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->date('date')->nullable();
            $table->string('location')->nullable();
            $table->string('photo')->nullable();
            $table->string('icon')->nullable();
            $table->smallInteger('order')->default(0);
            $table->enum('type', ['meeting', 'dating', 'proposal', 'engagement', 'prewedding', 'other'])->default('other');
            $table->timestamps();

            $table->index(['invitation_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
