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
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->string('nomorRekamMedis')->unique();

            // relasi
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');     // user yang request
            $table->foreignId('pasien_id')->constrained('pasiens')->onDelete('cascade'); // pasien yang dikunjungi
            $table->foreignId('operator_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('dokter_id')->nullable()->constrained('dokters')->onDelete('set null');

            // data kunjungan
            $table->text('keluhan');
            $table->text('jenis_perawatan');
            $table->text('tanggal_request');        // tetap text
            $table->text('tanggal_kunjungan')->nullable();

            // status kunjungan
            $table->enum('status', [
                'pending', 'diproses', 'diterima', 'ditolak', 'selesai', 'dibatalkan'
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};