<?php

namespace App\Filament\Resources\BookingInspeksis\Pages;

use App\Enums\BookingInspeksiStatus;
use App\Enums\JadwalPerbaikanStatus;
use App\Filament\Resources\BookingInspeksis\BookingInspeksiResource;
use App\Filament\Resources\JadwalPerbaikans\JadwalPerbaikanResource;
use App\Models\BookingInspeksi;
use App\Models\HasilChecklist;
use App\Models\HasilInspeksi;
use App\Models\JadwalPerbaikan;
use App\Models\Jasa;
use App\Models\PerbaikanJasa;
use App\Models\PerbaikanJasaSparepart;
use App\Models\Sparepart;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Colors\Color;
use Illuminate\Database\Eloquent\Model;

class CreateBookingInspeksi extends CreateRecord
{
    protected static string $resource = BookingInspeksiResource::class;

    protected static ?string $title = 'Proses Inspeksi';

    public int|string|null $bookingInspeksiId;

    public ?BookingInspeksi $bookingInspeksi;

    public int|string|null $jadwalPerbaikanId;

    public function mount(int|string|null $bookingInspeksiId = null): void
    {
        if ($bookingInspeksiId) {
            $this->bookingInspeksiId = $bookingInspeksiId;
            $this->bookingInspeksi = BookingInspeksi::find($bookingInspeksiId);
        }

        parent::mount();
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label('Simpan Hasil Inspeksi'),

            Action::make('batalkanInspeksi')
                ->label('Batalkan Inspeksi')
                ->requiresConfirmation()
                ->action(fn() => $this->bookingInspeksi->update(['status' => BookingInspeksiStatus::DalamAntrian]))
                ->successRedirectUrl(fn() => $this->previousUrl ?? BookingInspeksiResource::getUrl('index'))
                ->color(Color::Rose),
        ];
    }

    protected function handleRecordCreation(array $data): Model
    {
        $hasilInspeksi = HasilInspeksi::create([
            'booking_inspeksi_id' => $this->bookingInspeksiId,
            'catatan' => $data['catatan'],
        ]);

        foreach ($data['hasil_checklist'] as $daftarChecklist) {
            foreach ($daftarChecklist as $checklistItem) {
                HasilChecklist::create([
                    'hasil_inspeksi_id' => $hasilInspeksi->id,
                    'checklist_item_id' => $checklistItem['id'],
                    'status' => $checklistItem['status'],
                    'catatan' => $checklistItem['catatan'],
                ]);
            }
        }

        $tanggalSelesaiTerakhirJadwalPerbaikan = JadwalPerbaikan::query()
            ->orderByDesc('tanggal_selesai')
            ->value('tanggal_selesai');

        $jadwalPerbaikan = JadwalPerbaikan::create([
            'hasil_inspeksi_id' => $hasilInspeksi->id,
            'mekanik_id' => $data['mekanik_id'],
            'tanggal_mulai' => $tanggalSelesaiTerakhirJadwalPerbaikan ? Carbon::parse($tanggalSelesaiTerakhirJadwalPerbaikan)->addHour() : today()->hours(8),
        ]);

        // Biaya awal untuk inspeksi
        $estimasiBiaya = 200_000;
        $estimasiDurasi = 0;

        if (!empty($data['perbaikan_jasa'])) {
            foreach ($data['perbaikan_jasa'] as $dataJasa) {
                $jasa = Jasa::find($dataJasa['id']);

                $perbaikanJasa = PerbaikanJasa::create([
                    'jadwal_perbaikan_id' => $jadwalPerbaikan->id,
                    'jasa_id' => $jasa->id,
                    'biaya' => $jasa->biaya,
                ]);

                $estimasiBiaya += $perbaikanJasa->biaya;
                $estimasiDurasi += $jasa->durasi_pengerjaan;

                foreach ($dataJasa['perbaikan_jasa_sparepart'] as $dataSparepart) {
                    $sparepart = Sparepart::find($dataSparepart['id']);

                    $perbaikanJasaSparepart = PerbaikanJasaSparepart::create([
                        'perbaikan_jasa_id' => $perbaikanJasa->id,
                        'sparepart_id' => $sparepart->id,
                        'jumlah' => $dataSparepart['jumlah'],
                        'harga_satuan' => $sparepart->harga_jual,
                        'total_harga' => $sparepart->harga_jual * $dataSparepart['jumlah'],
                    ]);

                    $estimasiBiaya += $perbaikanJasaSparepart->total_harga;

                    if ($sparepart->stok < $dataSparepart['jumlah']) {
                        Notification::make()
                            ->warning()
                            ->title('Jumlah sparepart yang digunakan melebihi stok tersedia ')
                            ->send();

                        $this->halt(true);
                    }

                    $sparepart->decrement('stok', $dataSparepart['jumlah']);
                }
            }
        }

        $hasilInspeksi->update([
            'estimasi_biaya' => $estimasiBiaya,
            'estimasi_durasi' => $estimasiDurasi,
        ]);

        $jadwalPerbaikan->update([
            'tanggal_selesai' => Carbon::parse($jadwalPerbaikan->tanggal_mulai)->addHours($estimasiDurasi),
        ]);

        $this->jadwalPerbaikanId = $jadwalPerbaikan->id;

        $this->bookingInspeksi->update(['status' => BookingInspeksiStatus::SelesaiInspeksi]);

        if ($estimasiDurasi == 0) {
            $jadwalPerbaikan->update([
                'status' => JadwalPerbaikanStatus::TidakMelanjutkanPerbaikan,
                'tanggal_mulai' => null,
                'tanggal_selesai' => null,
            ]);
        }

        return static::getModel()::find($this->bookingInspeksiId);
    }

    protected function getRedirectUrl(): string
    {
        return JadwalPerbaikanResource::getUrl('view', ['record' => $this->jadwalPerbaikanId]);
    }
}
