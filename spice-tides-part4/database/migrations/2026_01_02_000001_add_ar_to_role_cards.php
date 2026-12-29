<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('role_cards', function (Blueprint $table) {
            $table->string('marker_image_path')->nullable();
            $table->string('model_path')->nullable();
            $table->unsignedTinyInteger('target_index')->nullable()->unique();
        });

        Schema::table('ar_marker_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('island_id')->nullable()->change();
            $table->foreignId('role_card_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ar_marker_logs', fn (Blueprint $table) => $table->dropConstrainedForeignId('role_card_id'));
        Schema::table('role_cards', fn (Blueprint $table) => $table->dropColumn(['marker_image_path', 'model_path', 'target_index']));
    }
};
