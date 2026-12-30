<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('role_cards', function (Blueprint $table) {
            $table->string('timing', 100)->nullable();
            $table->unsignedTinyInteger('sort')->default(0);
        });

        Schema::create('pre_orders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email');
            $table->string('phone', 20);
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->string('note', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pre_orders');
        Schema::table('role_cards', fn (Blueprint $table) => $table->dropColumn(['timing', 'sort']));
    }
};
