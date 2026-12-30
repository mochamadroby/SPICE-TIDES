<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('islands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('slug', 120)->unique();
            $table->unsignedTinyInteger('sequence')->unique();
            $table->unsignedTinyInteger('level')->default(1)->index();
            $table->text('description')->nullable();
            $table->decimal('map_x', 5, 2)->default(50);
            $table->decimal('map_y', 5, 2)->default(50);
            $table->string('image_path')->nullable();
            $table->string('marker_image_path')->nullable();
            $table->string('marker_mind_path')->nullable();
            $table->string('model_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('islands');
    }
};
