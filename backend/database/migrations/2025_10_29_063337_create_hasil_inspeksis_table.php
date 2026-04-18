<?php

use App\Models\BookingInspeksi;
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
        Schema::create('hasil_inspeksis', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(BookingInspeksi::class)->constrained()->cascadeOnDelete();
            $table->text('catatan')->nullable();
            $table->decimal('estimasi_biaya', 10, 2)->default(0);
            $table->unsignedInteger('estimasi_durasi')->default(0)->comment('Dalam jam');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_inspeksis');
    }
};
