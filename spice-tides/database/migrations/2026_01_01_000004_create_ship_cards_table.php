<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ship_cards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 100);
            $table->enum('category', ['gear_dek1', 'gear_dek2', 'gear_dek3', 'gear_dek4', 'gear_dek5', 'special'])->index();
            $table->text('effect');
            $table->unsignedSmallInteger('cost')->default(0);
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ship_cards');
    }
};
