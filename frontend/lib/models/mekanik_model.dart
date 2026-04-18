class MekanikModel {
  final int id;
  final String kode;
  final String nama;
  final String? nomorTelepon;
  final String? fotoUrl;
  final String? spesialisasi;
  final int kapasitasHarian;
  final String statusKerja;

  const MekanikModel({
    required this.id,
    required this.kode,
    required this.nama,
    this.nomorTelepon,
    this.fotoUrl,
    this.spesialisasi,
    required this.kapasitasHarian,
    required this.statusKerja,
  });

  factory MekanikModel.make(Map<String, dynamic> data) {
    return MekanikModel(
      id: data['id'],
      kode: data['kode'],
      nama: data['nama'],
      nomorTelepon: data['telepon'],
      fotoUrl: data['foto_url'],
      spesialisasi: data['spesialisasi'],
      kapasitasHarian: data['kapasitas_harian'],
      statusKerja: data['status_kerja'],
    );
  }
}
