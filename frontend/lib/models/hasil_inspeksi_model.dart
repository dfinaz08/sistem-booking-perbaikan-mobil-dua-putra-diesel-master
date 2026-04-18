import 'package:frontend/models/hasil_checklist_model.dart';
import 'package:frontend/models/jadwal_perbaikan_model.dart';

class HasilInspeksiModel {
  final int id;
  final int bookingInspeksiId;
  final String? catatan;
  final int estimasiBiaya;
  final int estimasiDurasi;
  final List<HasilChecklistModel>? daftarHasilChecklistModel;
  final JadwalPerbaikanModel? jadwalPerbaikanModel;

  const HasilInspeksiModel({
    required this.id,
    required this.bookingInspeksiId,
    this.catatan,
    required this.estimasiBiaya,
    required this.estimasiDurasi,
    this.daftarHasilChecklistModel,
    this.jadwalPerbaikanModel,
  });

  factory HasilInspeksiModel.make(Map<String, dynamic> data) {
    return HasilInspeksiModel(
      id: data['id'],
      bookingInspeksiId: data['booking_inspeksi_id'],
      catatan: data['catatan'],
      estimasiBiaya: data['estimasi_biaya'],
      estimasiDurasi: data['estimasi_durasi'],
      daftarHasilChecklistModel:
          (data['daftar_hasil_checklist'] as List<dynamic>?)
              ?.map((e) => HasilChecklistModel.make(e))
              .toList(),
      jadwalPerbaikanModel: data['jadwal_perbaikan'] != null
          ? JadwalPerbaikanModel.make(data['jadwal_perbaikan'])
          : null,
    );
  }
}
