import 'dart:convert';

import 'package:frontend/constants/constans.dart';
import 'package:frontend/core/api_client.dart';
import 'package:frontend/models/booking_inspeksi_model.dart';

class BookingInspeksiService {
  final ApiClient _apiClient = ApiClient();

  Future<List<BookingInspeksiModel>> getSemuaBookingInspeksi() async {
    try {
      final response = await _apiClient.get(
        "$apiV1EndpointUrl/booking-inspeksi",
      );

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        final List<dynamic> data = body['data']['booking_inspeksi'];
        return data.map((e) => BookingInspeksiModel.make(e)).toList();
      } else {
        final body = jsonDecode(response.body);
        throw Exception(
          body['message'] ?? 'Gagal mengambil data booking inspeksi',
        );
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<List<int>> getWaktuDibooking(String tanggal) async {
    try {
      final response = await _apiClient.get(
        "$apiV1EndpointUrl/booking-inspeksi/waktu-dibooking?tanggal=$tanggal",
      );

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        final List<dynamic> data = body['data']['waktu_dibooking'];
        return data.map((e) => e as int).toList();
      } else {
        final body = jsonDecode(response.body);
        throw Exception(
          body['message'] ?? 'Gagal mengambil data waktu dibooking',
        );
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<bool> buatBookingInspeksi({
    required int kendaraanId,
    required String jadwalInspeksi,
    required String keluhan,
  }) async {
    try {
      final response = await _apiClient.post(
        "$apiV1EndpointUrl/booking-inspeksi",
        body: {
          'kendaraan_id': kendaraanId,
          'jadwal_inspeksi': jadwalInspeksi,
          'keluhan': keluhan,
        },
      );

      if (response.statusCode == 200 || response.statusCode == 201) {
        return true;
      } else {
        final body = jsonDecode(response.body);
        throw Exception(body['message'] ?? 'Gagal membuat booking inspeksi');
      }
    } catch (e) {
      rethrow;
    }
  }

  Future<BookingInspeksiModel> getBookingInspeksiById(int id) async {
    try {
      final response = await _apiClient.get(
        "$apiV1EndpointUrl/booking-inspeksi/$id",
      );

      if (response.statusCode == 200) {
        final body = jsonDecode(response.body);
        final data = body['data']['booking_inspeksi'];

        return BookingInspeksiModel.make(data);
      } else {
        final body = jsonDecode(response.body);
        throw Exception(
          body['message'] ?? 'Gagal mengambil data booking inspeksi',
        );
      }
    } catch (e) {
      rethrow;
    }
  }
}
