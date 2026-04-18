import 'package:frontend/models/hasil_inspeksi_model.dart';
import 'package:frontend/models/kendaraan_model.dart';

class BookingInspeksiModel {
  final int id;
  final int pelangganId;
  final int kendaraanId;
  final String keluhan;
  final String jadwalInspeksi;
  final String status;
  final KendaraanModel kendaraanModel;
  final HasilInspeksiModel? hasilInspeksiModel;

  const BookingInspeksiModel({
    required this.id,
    required this.pelangganId,
    required this.kendaraanId,
    required this.keluhan,
    required this.jadwalInspeksi,
    required this.status,
    required this.kendaraanModel,
    this.hasilInspeksiModel,
  });

  factory BookingInspeksiModel.make(Map<String, dynamic> data) {
    return BookingInspeksiModel(
      id: data['id'],
      pelangganId: data['pelanggan_id'],
      kendaraanId: data['kendaraan_id'],
      keluhan: data['keluhan'],
      jadwalInspeksi: data['jadwal_inspeksi'],
      status: data['status'],
      kendaraanModel: KendaraanModel.make(data['kendaraan']),
      hasilInspeksiModel: data['hasil_inspeksi'] != null
          ? HasilInspeksiModel.make(data['hasil_inspeksi'])
          : null,
    );
  }
}
