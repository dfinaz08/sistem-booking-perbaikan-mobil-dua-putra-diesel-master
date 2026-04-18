import 'package:frontend/constants/constans.dart';
import 'package:frontend/core/api_client.dart';
// import 'package:frontend/utils/exception_handler.dart'; // Dihapus

class JadwalPerbaikanService {
  final ApiClient _apiClient = ApiClient();
  final String _baseUrl = '$apiV1EndpointUrl/booking-inspeksi';

  Future<void> melanjutkan(int jadwalId) async {
    final url = '$_baseUrl/$jadwalId/melanjutkan';

    try {
      final response = await _apiClient.post(url);

      if (response.statusCode == 200) {
        return;
      } else {
        throw Exception('Gagal melanjutkan perbaikan: ${response.statusCode}');
      }
    } catch (e) {
      // Penanganan Exception standar
      rethrow;
    }
  }

  Future<void> tidakMelanjutkan(int jadwalId) async {
    final url = '$_baseUrl/$jadwalId/tidak-melanjutkan';

    try {
      final response = await _apiClient.post(url);

      if (response.statusCode == 200) {
        return;
      } else {
        throw Exception(
          'Gagal mengubah status menjadi TIDAK DILANJUTKAN: ${response.statusCode}',
        );
      }
    } catch (e) {
      // Penanganan Exception standar
      rethrow;
    }
  }

  // FUNGSI SETELAH PEMBAYARAN FINAL BERHASIL
  Future<void> selesaiPembayaran(int jadwalId) async {
    final url = '$_baseUrl/$jadwalId/selesai-pembayaran';

    try {
      final response = await _apiClient.post(url);

      if (response.statusCode == 200) {
        return;
      } else {
        throw Exception(
          'Gagal mengubah status menjadi SELESAI: ${response.statusCode}',
        );
      }
    } catch (e) {
      // Penanganan Exception standar
      rethrow;
    }
  }
}
