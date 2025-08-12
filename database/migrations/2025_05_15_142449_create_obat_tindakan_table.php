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
        Schema::create('obat_tindakan', function (Blueprint $table) {
            $table->id('id_obat_tindakan');
            $table->string('kode_obat_tindakan')->nullable();
            $table->string('nama_obat_tindakan')->nullable();
            $table->date('exp_date')->nullable();
            $table->decimal('harga', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat_tindakan');
    }
};
