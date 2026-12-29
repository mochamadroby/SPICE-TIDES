<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('island_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['waiting', 'playing', 'finished', 'abandoned'])->default('waiting');
            $table->unsignedTinyInteger('player_count')->default(2);
            $table->unsignedInteger('score')->default(0);
            $table->unsignedSmallInteger('current_turn')->default(1);
            $table->json('state')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_sessions');
    }
};
