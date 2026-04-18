import 'dart:convert';
import 'dart:io';

import 'package:frontend/constants/constans.dart';
import 'package:frontend/core/api_client.dart';
import 'package:frontend/core/session_manager.dart';
import 'package:frontend/models/pelanggan_model.dart';

class AuthService {
  final ApiClient _apiClient = ApiClient();

  Future<bool> login(String email, String password) async {
    try {
      final response = await _apiClient.post(
        '$apiV1EndpointUrl/login',
        body: {'email': email, 'password': password},
      );

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);

        final String token = body['data']['auth_token'];
        await SessionManager.saveToken(token);

        return true;
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Login gagal');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<bool> register(
    String nama,
    String email,
    String nomorTelepon,
    String alamat,
    String password,
  ) async {
    try {
      final response = await _apiClient.post(
        '$apiV1EndpointUrl/register',
        body: {
          'name': nama,
          'email': email,
          'telepon': nomorTelepon,
          'alamat': alamat,
          'password': password,
        },
      );

      if (response.statusCode == 200 || response.statusCode == 201) {
        return true;
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Registrasi gagal');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<void> logout() async {
    try {
      await _apiClient.post('$apiV1EndpointUrl/logout');
    } catch (e) {
      rethrow;
    } finally {
      await SessionManager.removeToken();
    }
  }

  Future<PelangganModel> getCurrentUser() async {
    try {
      final response = await _apiClient.get('$apiV1EndpointUrl/user');

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        return PelangganModel.make(body['data']);
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Gagal mengambil data user');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<bool> updateProfilePhoto(File file) async {
    try {
      final response = await _apiClient.postMultipart(
        '$apiV1EndpointUrl/perbarui-profil',
        files: {'foto_url': file},
      );

      if (response.statusCode == 200) {
        return true;
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Gagal memperbarui foto profil');
      }
    } catch (e) {
      rethrow;
    }
  }
}
