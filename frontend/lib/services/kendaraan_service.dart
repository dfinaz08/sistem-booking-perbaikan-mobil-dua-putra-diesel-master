import 'dart:convert';
import 'dart:io';

import 'package:frontend/constants/constans.dart';
import 'package:frontend/core/api_client.dart';
import 'package:frontend/models/kendaraan_model.dart';

class KendaraanService {
  final ApiClient _apiClient = ApiClient();

  Future<List<KendaraanModel>> getSemuaKendaraan() async {
    try {
      final response = await _apiClient.get("$apiV1EndpointUrl/kendaraan");

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        final List<dynamic> data = body['data']['kendaraan'];
        return data.map((e) => KendaraanModel.make(e)).toList();
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Gagal mengambil data kendaraan');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<bool> tambahKendaraan({
    required String nomorPlat,
    required String nomorRangka,
    required String nomorMesin,
    required String merek,
    required String model,
    required String tahun,
    required File file,
  }) async {
    try {
      Map<String, String> fields = {
        'nomor_plat': nomorPlat,
        'nomor_rangka': nomorRangka,
        'nomor_mesin': nomorMesin,
        'merek': merek,
        'model': model,
        'tahun': tahun,
      };

      final response = await _apiClient.postMultipart(
        "$apiV1EndpointUrl/kendaraan",
        fields: fields,
        files: {'foto_url': file},
      );

      if (response.statusCode == 201 || response.statusCode == 200) {
        return true;
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Gagal menambah kendaraan');
      }
    } catch (e) {
      rethrow;
    }
  }
}
