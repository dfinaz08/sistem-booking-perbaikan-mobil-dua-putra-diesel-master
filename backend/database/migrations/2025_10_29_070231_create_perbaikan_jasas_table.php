<?php

use App\Enums\PerbaikanJasaStatus;
use App\Models\JadwalPerbaikan;
use App\Models\Jasa;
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
        Schema::create('perbaikan_jasas', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(JadwalPerbaikan::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Jasa::class)->constrained()->cascadeOnDelete();
            $table->decimal('biaya', 10, 2)->default(0);
            $table->string('status')->default(PerbaikanJasaStatus::DalamAntrian);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perbaikan_jasas');
    }
};
