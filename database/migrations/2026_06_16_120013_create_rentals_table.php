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
        Schema::create('rentals', function (Blueprint $table) {

            $table->id();

            $table->foreignId('customer_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('playstation_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('tanggal_mulai');

            $table->integer('lama_sewa_hari');

            $table->date('tanggal_selesai');

            $table->decimal('harga_per_hari', 12, 2);

            $table->decimal('total_biaya', 12, 2);

            $table->enum('status_rental', [
                'Menunggu Pengiriman',
                'Aktif',
                'Jatuh Tempo',
                'Selesai'
            ])->default('Menunggu Pengiriman');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
