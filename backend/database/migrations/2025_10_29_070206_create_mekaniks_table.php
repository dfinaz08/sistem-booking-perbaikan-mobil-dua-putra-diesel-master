<?php

use App\Enums\MekanikStatusKerja;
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
        Schema::create('mekaniks', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('telepon')->unique()->nullable();
            $table->string('foto_url')->nullable();
            $table->string('spesialisasi')->nullable();
            $table->unsignedInteger('kapasitas_harian')->default(2)->comment('Maksimal job per hari');
            $table->string('status_kerja')->default(MekanikStatusKerja::Aktif);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mekaniks');
    }
};
