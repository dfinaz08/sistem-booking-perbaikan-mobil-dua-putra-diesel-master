<?php

use App\Enums\BookingInspeksiStatus;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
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
        Schema::create('booking_inspeksis', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Pelanggan::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Kendaraan::class)->constrained()->cascadeOnDelete();
            $table->text('keluhan');
            $table->dateTime('jadwal_inspeksi');
            $table->string('status')->default(BookingInspeksiStatus::DalamAntrian);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_inspeksis');
    }
};
