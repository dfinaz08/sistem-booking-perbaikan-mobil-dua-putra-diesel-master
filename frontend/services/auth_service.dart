import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:frontend/models/jasa_model.dart';
import 'package:http/http.dart' as http;

// Definisi Error Khusus
class ApiException implements Exception {
  final String message;
  ApiException(this.message);

  @override
  String toString() => 'ApiException: $message';
}

// Kelas Service untuk menangani semua proses Auth
class AuthService {
  /// Ganti Bagian ini sama IP laptop kalo buka aplikasinya lewat hp
  /// Di terminal jalanin ipconfig buat dapet ip laptopnya
  final String baseUrl = 'http://10.121.108.73:8000/api/v1';

  final FlutterSecureStorage _storage = const FlutterSecureStorage();

  // Headers standar untuk request JSON
  final Map<String, String> _headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  };

  /// Melakukan proses login dan menyimpan token jika berhasil.
  /// Melempar ApiException jika API mengembalikan status non-200.
  Future<void> login({required String email, required String password}) async {
    final url = Uri.parse('$baseUrl/login');

    final body = json.encode({'email': email, 'password': password});

    try {
      final response = await http.post(url, headers: _headers, body: body);

      if (response.statusCode == 200) {
        final responseData = json.decode(response.body);
        final token = responseData['data']['auth_token'];

        if (token == null) {
          throw ApiException('Token tidak ditemukan dalam respons.');
        }

        // Simpan token dengan aman
        await _storage.write(key: 'auth_token', value: token);
      } else {
        // Tangani error spesifik dari backend (misalnya validasi gagal)
        final responseData = json.decode(response.body);
        final errorMessage =
            responseData['message'] ??
            'Login gagal. Silakan cek kredensial Anda.';
        throw ApiException(errorMessage);
      }
    } on http.ClientException {
      // Tangani masalah koneksi jaringan/server
      throw ApiException(
        'Tidak dapat terhubung ke server. Periksa koneksi Anda.',
      );
    } catch (e) {
      // Re-throw error sebagai ApiException untuk ditangkap di UI
      if (e is ApiException) rethrow;
      throw ApiException('Terjadi kesalahan tidak terduga: ${e.toString()}');
    }
  }

  Future<Map<String, dynamic>> googleLogin(String accessToken) async {
    // Ubah URL sesuai endpoint SSO Anda
    final url = Uri.parse('$baseUrl/login/google');

    // Body hanya berisi access_token dari Google
    final body = json.encode({'access_token': accessToken});

    try {
      final response = await http.post(url, headers: _headers, body: body);

      if (response.statusCode == 200) {
        final responseData = json.decode(response.body);
        final token = responseData['access_token'];

        if (token == null) {
          throw ApiException('Token autentikasi server tidak ditemukan.');
        }

        // Simpan token Sanctum dari Laravel
        await _storage.write(key: 'auth_token', value: token);

        // Kembalikan data user atau respons lainnya
        return responseData;
      } else {
        // Tangani error dari Laravel Socialite (Invalid Token)
        final responseData = json.decode(response.body);
        final errorMessage =
            responseData['message'] ?? 'SSO Google gagal. Token ditolak.';
        throw ApiException(errorMessage);
      }
    } on http.ClientException {
      throw ApiException(
        'Tidak dapat terhubung ke server. Periksa koneksi Anda.',
      );
    } catch (e) {
      if (e is ApiException) rethrow;
      throw ApiException(
        'Terjadi kesalahan SSO tidak terduga: ${e.toString()}',
      );
    }
  }

  /// Melakukan proses registrasi user baru.
  /// Melempar ApiException jika API mengembalikan status non-201.
  Future<void> register({
    required String name,
    required String email,
    required String password,
    required String confirmPassword,
    required String address,
    required String phone,
  }) async {
    // Ubah URL sesuai endpoint register Anda
    final url = Uri.parse('$baseUrl/register');

    final body = json.encode({
      'name': name,
      'email': email,
      'password': password,
      'password_confirmation': confirmPassword,
      // TAMBAHAN FIELD BARU
      'alamat': address,
      'telepon': phone,
    });

    try {
      final response = await http.post(url, headers: _headers, body: body);

      if (response.statusCode == 201) {
        // Registrasi berhasil. Tidak perlu menyimpan token di sini.
        return;
      } else {
        final responseData = json.decode(response.body);
        String errorMessage =
            responseData['message'] ?? 'Gagal mendaftar. Silakan coba lagi.';

        // Cek jika ada error validasi dari Laravel
        if (responseData['errors'] != null && responseData['errors'] is Map) {
          // Ambil error validasi pertama yang ditemukan
          final errorsMap = responseData['errors'] as Map<String, dynamic>;
          final firstKey = errorsMap.keys.first;
          errorMessage = errorsMap[firstKey] is List
              ? errorsMap[firstKey][0]
              : errorsMap[firstKey].toString();
        }
        print(errorMessage);
        throw ApiException(errorMessage);
      }
    } on http.ClientException {
      throw ApiException(
        'Tidak dapat terhubung ke server. Periksa koneksi Anda.',
      );
    } catch (e) {
      if (e is ApiException) rethrow;
      print(e.toString());
      throw ApiException('Terjadi kesalahan tidak terduga: ${e.toString()}');
    }
  }

  // Fungsi utilitas untuk logout (opsional, tapi baik ditambahkan di sini)
  Future<void> logout() async {
    await _storage.delete(key: 'auth_token');
  }

  Future<Map<String, String>> _getAuthHeaders() async {
    final token = await _storage.read(key: 'auth_token');
    if (token == null) {
      throw ApiException('Token tidak ditemukan. Silakan login ulang.');
    }
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'Authorization': 'Bearer $token',
    };
  }

  Future<List<Jasa>> getJasa() async {
    // ... (Kode getJasa Anda sudah benar)
    final url = Uri.parse('$baseUrl/jasa');
    try {
      final headers = await _getAuthHeaders();
      final response = await http.get(url, headers: headers);
      final responseData = json.decode(response.body);

      if (response.statusCode == 200) {
        final List<dynamic> data = responseData['data']['jasa'];
        return data.map((json) => Jasa.fromJson(json)).toList();
      } else {
        throw ApiException(
          responseData['message'] ?? 'Gagal memuat data jasa.',
        );
      }
    } on http.ClientException {
      throw ApiException(
        'Tidak dapat terhubung ke server. Periksa koneksi Anda.',
      );
    } catch (e) {
      if (e is ApiException) rethrow;

      throw ApiException('Kesalahan tidak terduga: ${e.toString()}');
    }
  }
}
