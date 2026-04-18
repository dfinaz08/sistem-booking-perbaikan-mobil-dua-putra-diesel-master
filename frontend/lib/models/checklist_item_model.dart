import 'package:frontend/models/jenis_inspeksi_model.dart';

class ChecklistItemModel {
  final int id;
  final int jenisInspeksiId;
  final String kode;
  final String nama;
  final String? keterangan;
  final String metode;
  final String? alat;
  final int urutan;
  final bool wajibDiisi;
  final bool ditampilkan;
  final JenisInspeksiModel jenisInspeksiModel;

  const ChecklistItemModel({
    required this.id,
    required this.jenisInspeksiId,
    required this.kode,
    required this.nama,
    this.keterangan,
    required this.metode,
    this.alat,
    required this.urutan,
    required this.wajibDiisi,
    required this.ditampilkan,
    required this.jenisInspeksiModel,
  });

  factory ChecklistItemModel.make(Map<String, dynamic> data) {
    return ChecklistItemModel(
      id: data['id'],
      jenisInspeksiId: data['jenis_inspeksi_id'],
      kode: data['kode'],
      nama: data['nama'],
      metode: data['metode'],
      urutan: data['urutan'],
      wajibDiisi: data['wajib_diisi'],
      ditampilkan: data['ditampilkan'],
      jenisInspeksiModel: JenisInspeksiModel.make(data['jenis_inspeksi']),
    );
  }
}
