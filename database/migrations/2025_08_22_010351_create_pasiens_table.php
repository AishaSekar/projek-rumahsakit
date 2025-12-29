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
        Schema::create('pasiens', function (Blueprint $table) {
            $table->id();
            $table->char('nomorPasien');            
            $table->text('namaPasien');
            $table->text('tanggalLahir');
            $table->string('jenisKelamin');
            $table->text('alamatPasien');
            $table->text('kotaPasien');
            $table->text('usiaPasien');             
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            // Definisi foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');  // kalau user dihapus, pasien ikut terhapus
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasiens');
    }
};