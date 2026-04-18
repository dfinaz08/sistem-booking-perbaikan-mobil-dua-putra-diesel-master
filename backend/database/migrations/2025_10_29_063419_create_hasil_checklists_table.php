<?php

use App\Enums\HasilChecklistStatus;
use App\Models\ChecklistItem;
use App\Models\HasilInspeksi;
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
        Schema::create('hasil_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(HasilInspeksi::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ChecklistItem::class)->constrained()->cascadeOnDelete();
            $table->string('status')->default(HasilChecklistStatus::TidakDiperiksa);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_checklists');
    }
};
