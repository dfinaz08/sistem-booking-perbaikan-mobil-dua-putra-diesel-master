import 'package:frontend/constants/constans.dart';

class JasaModel {
  final int id;
  final String kode;
  final String nama;
  final String? fotoUrl;
  final String? deskripsi;
  final int durasiPengerjaan;
  final int biaya;
  final String? garansi;

  const JasaModel({
    required this.id,
    required this.kode,
    required this.nama,
    this.fotoUrl,
    this.deskripsi,
    required this.durasiPengerjaan,
    required this.biaya,
    required this.garansi,
  });

  factory JasaModel.make(Map<String, dynamic> data) {
    return JasaModel(
      id: data['id'],
      kode: data['kode'],
      nama: data['nama'],
      fotoUrl:
          "$baseEndpointUrl/${data['foto_url']?.toString().replaceFirst('/', '')}",
      deskripsi: data['deskripsi'],
      durasiPengerjaan: data['durasi_pengerjaan'],
      biaya: data['biaya'],
      garansi: data['garansi'],
    );
  }
}
