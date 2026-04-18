import 'package:frontend/models/mekanik_model.dart';
import 'package:frontend/models/perbaikan_jasa_model.dart';

class JadwalPerbaikanModel {
  final int id;
  final int hasilInspeksiId;
  final int mekanikId;
  final String? tanggalMulai;
  final String? tanggalSelesai;
  final String status;
  final MekanikModel mekanikModel;
  final List<PerbaikanJasaModel>? perbaikanJasaModel;

  const JadwalPerbaikanModel({
    required this.id,
    required this.hasilInspeksiId,
    required this.mekanikId,
    this.tanggalMulai,
    this.tanggalSelesai,
    required this.status,
    required this.mekanikModel,
    this.perbaikanJasaModel,
  });

  factory JadwalPerbaikanModel.make(Map<String, dynamic> data) {
    return JadwalPerbaikanModel(
      id: data['id'],
      hasilInspeksiId: data['hasil_inspeksi_id'],
      mekanikId: data['mekanik_id'],
      tanggalMulai: data['tanggal_mulai'],
      tanggalSelesai: data['tanggal_selesai'],
      status: data['status'],
      mekanikModel: MekanikModel.make(data['mekanik']),
      perbaikanJasaModel: (data['perbaikan_jasa'] as List<dynamic>?)
          ?.map((e) => PerbaikanJasaModel.make(e))
          .toList(),
    );
  }
}
