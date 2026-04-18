<?php

use App\Enums\JadwalPerbaikanStatus;
use App\Models\HasilInspeksi;
use App\Models\Mekanik;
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
        Schema::create('jadwal_perbaikans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(HasilInspeksi::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Mekanik::class)->constrained()->cascadeOnDelete();
            $table->dateTime('tanggal_mulai')->nullable();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->string('status')->default(JadwalPerbaikanStatus::MenungguKonfirmasiPerbaikan);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_perbaikans');
    }
};
