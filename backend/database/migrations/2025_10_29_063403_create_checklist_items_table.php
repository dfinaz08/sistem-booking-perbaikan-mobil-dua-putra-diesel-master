<?php

use App\Models\JenisInspeksi;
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
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(JenisInspeksi::class)->constrained()->cascadeOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->text('keterangan')->nullable();
            $table->text('metode');
            $table->string('alat')->nullable();
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->boolean('wajib_diisi')->default(true);
            $table->boolean('ditampilkan')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklist_items');
    }
};
