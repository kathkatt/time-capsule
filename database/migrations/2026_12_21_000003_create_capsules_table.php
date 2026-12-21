<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capsules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('recipient_name');
            $table->string('recipient_email')->nullable();
            $table->longText('message_body');
            $table->string('image_path')->nullable();
            $table->string('mood_tag')->default('Hopeful');
            $table->dateTime('unlock_at');
            $table->boolean('is_public')->default(false);
            $table->string('share_code', 32)->unique();
            $table->timestamps();

            $table->index(['is_public', 'unlock_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capsules');
    }
};
