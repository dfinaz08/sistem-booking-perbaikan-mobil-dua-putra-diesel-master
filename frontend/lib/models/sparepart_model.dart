class SparepartModel {
  final int id;
  final String kode;
  final String nama;
  final String merek;
  final String? fotoUrl;
  final String modelKendaraan;
  final String tahunKendaraan;
  final String material;
  final String ukuran;
  final String nomorPartOe;
  final String nomorPartAlternatif;
  final String? deskripsi;
  final int hargaBeli;
  final int hargaJual;
  final int stok;

  const SparepartModel({
    required this.id,
    required this.kode,
    required this.nama,
    required this.merek,
    this.fotoUrl,
    required this.modelKendaraan,
    required this.tahunKendaraan,
    required this.material,
    required this.ukuran,
    required this.nomorPartOe,
    required this.nomorPartAlternatif,
    this.deskripsi,
    required this.hargaBeli,
    required this.hargaJual,
    required this.stok,
  });

  factory SparepartModel.make(Map<String, dynamic> data) {
    return SparepartModel(
      id: data['id'],
      kode: data['kode'],
      nama: data['nama'],
      merek: data['merek'],
      modelKendaraan: data['model_kendaraan'],
      tahunKendaraan: data['tahun_kendaraan'],
      material: data['material'],
      ukuran: data['ukuran'],
      nomorPartOe: data['nomor_part_oe'],
      nomorPartAlternatif: data['nomor_part_alternatif'],
      hargaBeli: data['harga_beli'],
      hargaJual: data['harga_jual'],
      stok: data['stok'],
    );
  }
}
