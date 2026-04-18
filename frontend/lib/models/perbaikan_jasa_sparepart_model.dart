import 'package:frontend/models/sparepart_model.dart';

class PerbaikanJasaSparepartModel {
  final int id;
  final int perbaikanJasaId;
  final int sparepartId;
  final int jumlah;
  final int hargaSatuan;
  final int totalHarga;
  final SparepartModel? sparepartModel;

  const PerbaikanJasaSparepartModel({
    required this.id,
    required this.perbaikanJasaId,
    required this.sparepartId,
    required this.jumlah,
    required this.hargaSatuan,
    required this.totalHarga,
    this.sparepartModel,
  });

  factory PerbaikanJasaSparepartModel.make(Map<String, dynamic> data) {
    return PerbaikanJasaSparepartModel(
      id: data['id'],
      perbaikanJasaId: data['perbaikan_jasa_id'],
      sparepartId: data['sparepart_id'],
      jumlah: data['jumlah'],
      hargaSatuan: data['harga_satuan'],
      totalHarga: data['total_harga'],
      sparepartModel: data['sparepart'] != null
          ? SparepartModel.make(data['sparepart'])
          : null,
    );
  }
}
