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
        Schema::create('riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kunjungan_id')->constrained('kunjungans')->onDelete('cascade');
            $table->foreignId('ruangan_id')->nullable()->constrained('ruangan')->onDelete('set null');

            $table->text('penyakitPasien');
            $table->text('diagnosa_dokter')->nullable();
            $table->text('perawatan')->nullable();
            $table->text('obat')->nullable();
            $table->text('dosis')->nullable();

            $table->text('tanggalMasuk')->nullable();
            $table->text('tanggalKeluar')->nullable();
            $table->enum('status', ['sembuh', 'sakit'])->default('sakit');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riwayats');
    }
};
