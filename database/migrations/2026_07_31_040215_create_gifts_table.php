<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->onDelete('cascade');
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('account_holder');
            $table->string('qr_image')->nullable();
            $table->string('icon')->nullable();
            $table->text('address')->nullable();
            $table->text('address_notes')->nullable();
            $table->smallInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['invitation_id', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gifts');
    }
};
