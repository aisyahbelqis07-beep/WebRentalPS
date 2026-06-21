<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_playstations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('rental_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('foto_bukti_pengembalian');

            $table->text('catatan')->nullable();

            $table->date('tanggal_pengembalian');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('return_playstations');
    }
};
