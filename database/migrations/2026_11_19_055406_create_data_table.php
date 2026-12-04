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
    Schema::create('data', function (Blueprint $table) {
        $table->string('kode')->primary();
        $table->string('nama');
        $table->string('alamat');
        $table->string('kecamatan');
        $table->string('kelurahan');
        $table->string('kota');
        $table->string('provinsi');
        $table->string('pendidikan');
        $table->string('telp');
        $table->string('umur');
        $table->longText('gambarBase64')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data');
    }
};
