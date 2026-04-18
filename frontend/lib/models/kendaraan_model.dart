import 'package:frontend/constants/constans.dart';

class KendaraanModel {
  final int id;
  final String nomorPlat;
  final String nomorRangka;
  final String nomorMesin;
  final String merek;
  final String model;
  final String tahun;
  final String fotoUrl;

  const KendaraanModel({
    required this.id,
    required this.nomorPlat,
    required this.nomorRangka,
    required this.nomorMesin,
    required this.merek,
    required this.model,
    required this.tahun,
    required this.fotoUrl,
  });

  factory KendaraanModel.make(Map<String, dynamic> data) {
    return KendaraanModel(
      id: data['id'],
      nomorPlat: data['nomor_plat'],
      nomorRangka: data['nomor_rangka'],
      nomorMesin: data['nomor_mesin'],
      merek: data['merek'],
      model: data['model'],
      tahun: data['tahun'],
      fotoUrl:
          "$baseEndpointUrl/${data['foto_url']?.toString().replaceFirst('/', '')}",
    );
  }
}
