<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('playstations', function (Blueprint $table) {

            $table->id();

            $table->string('kode_ps')->unique();

            $table->string('nama_unit');

            $table->enum('tipe_ps', [
                'PS3',
                'PS4',
                'PS5'
            ]);


            $table->decimal('harga_sewa_per_hari', 12, 2);

            $table->enum('status', [
                'Available',
                'Disewa',
                'Maintenance'
            ])->default('Available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('playstations');
    }
};
