import 'package:frontend/models/jasa_model.dart';
import 'package:frontend/models/perbaikan_jasa_sparepart_model.dart';

class PerbaikanJasaModel {
  final int id;
  final int jadwalPerbaikanId;
  final int jasaId;
  final int biaya;
  final String status;
  final JasaModel jasaModel;
  final List<PerbaikanJasaSparepartModel> perbaikanJasaSparepartModel;

  const PerbaikanJasaModel({
    required this.id,
    required this.jadwalPerbaikanId,
    required this.jasaId,
    required this.biaya,
    required this.status,
    required this.jasaModel,
    required this.perbaikanJasaSparepartModel,
  });

  factory PerbaikanJasaModel.make(Map<String, dynamic> data) {
    return PerbaikanJasaModel(
      id: data['id'],
      jadwalPerbaikanId: data['jadwal_perbaikan_id'],
      jasaId: data['jasa_id'],
      biaya: data['biaya'],
      status: data['status'],
      jasaModel: JasaModel.make(data['jasa']),
      perbaikanJasaSparepartModel:
          (data['perbaikan_jasa_spareparts'] as List<dynamic>)
              .map((e) => PerbaikanJasaSparepartModel.make(e))
              .toList(),
    );
  }
}
