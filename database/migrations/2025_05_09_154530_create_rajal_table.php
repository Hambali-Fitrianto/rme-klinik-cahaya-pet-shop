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
        Schema::create('rajal', function (Blueprint $table) {
            $table->id('id_rajal');
            $table->string('no_rm')->nullable(); // Akan di-generate otomatis, format HW001 dst
            $table->string('id_pendaftaran')->nullable(); // Akan di-reset harian, format A001 dst
            $table->string('status_pasien')->nullable();
            $table->string('nama_hewan')->nullable();
            $table->string('nama_pemilik')->nullable();
            $table->string('jenis_hewan')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('no_telepon')->nullable();
            $table->date('tanggal_masuk')->nullable();
            $table->text('alamat')->nullable();
            $table->text('keluhan')->nullable();
            $table->string('jenis')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('kebijakan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rajal');
    }
};
