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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
            $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
            $table->foreignId('approver_1_id')->constrained('users');
            $table->foreignId('approver_2_id')->constrained('users');
            $table->date('tanggal_booking');
            $table->date('tanggal_kembali');
            $table->string('tujuan');
            $table->float('konsumsi_bbm')->nullable();
            $table->enum('status_approver_1', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_approver_2', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_total', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
