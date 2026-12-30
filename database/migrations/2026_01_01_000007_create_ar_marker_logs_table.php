<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ar_marker_logs', function (Blueprint $table) {
            $table->id();
            // Nullable so guests can scan markers without an account.
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('island_id')->constrained()->cascadeOnDelete();
            $table->string('marker_code', 60);
            $table->string('device', 255)->nullable();
            $table->timestamp('scanned_at')->useCurrent()->index();
            $table->timestamps();
            $table->index(['island_id', 'scanned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ar_marker_logs');
    }
};
