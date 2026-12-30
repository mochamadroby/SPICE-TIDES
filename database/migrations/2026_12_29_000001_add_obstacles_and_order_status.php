<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obstacles', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('face')->unique();
            $table->string('name', 50);
            $table->string('counter', 100);
            $table->timestamps();
        });

        $rows = [['Badai', 'Layar Cadangan'], ['Bajak Laut', 'Meriam Haluan'], ['Karang', 'Kemudi Teguh'], ['Ombak Besar', 'Dayung Pinisi'], ['Pusaran', 'Lempar ulang dadu ini'], ['Sisi Kosong', 'Tidak perlu kartu']];

        foreach ($rows as $i => [$name, $counter]) {
            DB::table('obstacles')->insert(['face' => $i + 1, 'name' => $name, 'counter' => $counter, 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::table('pre_orders', fn (Blueprint $table) => $table->string('status', 10)->default('baru'));
    }

    public function down(): void
    {
        Schema::dropIfExists('obstacles');
        Schema::table('pre_orders', fn (Blueprint $table) => $table->dropColumn('status'));
    }
};
