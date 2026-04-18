import 'package:frontend/constants/constans.dart';

class PelangganModel {
  final int id;
  final String nama;
  final String email;
  final String alamat;
  final String nomorTelepon;
  final String? fotoUrl;
  final bool status;

  const PelangganModel({
    required this.id,
    required this.nama,
    required this.email,
    required this.alamat,
    required this.nomorTelepon,
    this.fotoUrl,
    required this.status,
  });

  factory PelangganModel.make(Map<String, dynamic> data) {
    return PelangganModel(
      id: data['id'],
      nama: data['nama'],
      email: data['email'],
      alamat: data['alamat'],
      nomorTelepon: data['telepon'],
      fotoUrl:
          "$baseEndpointUrl/${data['foto_url'].toString().replaceFirst('/', '')}",
      status: data['status'],
    );
  }
}
