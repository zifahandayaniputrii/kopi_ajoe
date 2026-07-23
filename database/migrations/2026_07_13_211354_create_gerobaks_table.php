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
    Schema::create('gerobaks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('barista_id')->constrained('users')->onDelete('cascade'); // Menghubungkan ke tabel user
        $table->string('area_monitoring'); // Nama area/lokasi
        $table->string('latitude');        // Koordinat latitude
        $table->string('longitude');       // Koordinat longitude
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gerobaks');
    }
};
