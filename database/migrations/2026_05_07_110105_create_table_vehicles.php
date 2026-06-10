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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kendaraan');
            $table->enum('type', ['angkutan orang', 'angkutan barang']);
            $table->boolean('milik_perusahaan')->default(true);
            $table->string('nama_perusahaan_sewa')->nullable();
            $table->float('konsumsi_bbm_liter')->default(0);
            $table->date('jadwal_service_terakhir')->nullable();
            $table->enum('status', ['tersedia', 'digunakan', 'perbaikan'])->default('tersedia');
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
