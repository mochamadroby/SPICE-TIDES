<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spice_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('island_id')->constrained()->restrictOnDelete();
            $table->string('code', 30)->unique();
            $table->string('name', 100);
            $table->enum('type', ['pala', 'cengkeh', 'lada', 'kayu_manis', 'mutiara'])->index();
            $table->unsignedSmallInteger('points')->default(1);
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->text('description')->nullable();
            $table->text('fun_fact')->nullable();
            $table->string('image_path')->nullable();
            $table->string('marker_image_path')->nullable();
            $table->string('model_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spice_cards');
    }
};
