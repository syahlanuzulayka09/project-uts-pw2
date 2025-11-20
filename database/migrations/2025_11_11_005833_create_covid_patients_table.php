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
    Schema::create('covid_patients', function (Blueprint $table) {
        $table->id();
        $table->string('nama_pasien');
        $table->integer('umur');
        $table->string('jenis_kelamin');
        $table->text('alamat');
        $table->string('status_covid');
        $table->date('tanggal_periksa');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('covid_patients');
    }
};
