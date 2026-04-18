import "dart:convert";

import "package:frontend/constants/constans.dart";
import "package:frontend/core/api_client.dart";
import "package:frontend/models/jasa_model.dart";

class JasaService {
  final ApiClient _apiClient = ApiClient();

  Future<List<JasaModel>> getSemuaJasa() async {
    try {
      final response = await _apiClient.get("$apiV1EndpointUrl/jasa");

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        final List<dynamic> data = body['data']['jasa'];
        return data.map((e) => JasaModel.make(e)).toList();
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? "Gagal mengambil data jasa");
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<JasaModel> getJasaById(int id) async {
    try {
      final response = await _apiClient.get("$apiV1EndpointUrl/jasa/$id");

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        final data = body['data']?['jasa'];
        return JasaModel.make(data);
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? "Gagal mengambil data jasa");
      }
    } catch (e) {
      rethrow;
    }
  }
}
