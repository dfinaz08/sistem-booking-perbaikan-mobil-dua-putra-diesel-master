class JenisInspeksiModel {
  final int id;
  final String kode;
  final String nama;
  final String? deskripsi;
  final int urutan;
  final bool ditampilkan;

  const JenisInspeksiModel({
    required this.id,
    required this.kode,
    required this.nama,
    this.deskripsi,
    required this.urutan,
    required this.ditampilkan,
  });

  factory JenisInspeksiModel.make(Map<String, dynamic> data) {
    return JenisInspeksiModel(
      id: data['id'],
      kode: data['kode'],
      nama: data['nama'],
      urutan: data['urutan'],
      ditampilkan: data['ditampilkan'],
    );
  }
}
