<?php

use App\Models\PerbaikanJasa;
use App\Models\Sparepart;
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
        Schema::create('perbaikan_jasa_spareparts', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(PerbaikanJasa::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Sparepart::class)->constrained()->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(0);
            $table->decimal('harga_satuan', 10, 2)->default(0);
            $table->decimal('total_harga', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbaikan_jasa_spareparts');
    }
};
