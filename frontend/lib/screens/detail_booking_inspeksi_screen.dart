import 'dart:convert';

import 'package:flutter/material.dart';
import 'package:frontend/constants/constans.dart';
import 'package:frontend/core/api_client.dart';
import 'package:frontend/models/booking_inspeksi_model.dart';
import 'package:frontend/models/pelanggan_model.dart';
import 'package:frontend/services/auth_service.dart';
import 'package:frontend/services/booking_inspeksi_service.dart';
import 'package:frontend/services/jadwal_perbaikan_service.dart';
import 'package:intl/intl.dart';

import 'payment_webview_screen.dart';

class DetailBookingInspeksiScreen extends StatefulWidget {
  final int bookingInspeksiId;

  const DetailBookingInspeksiScreen({
    super.key,
    required this.bookingInspeksiId,
  });

  @override
  State<DetailBookingInspeksiScreen> createState() =>
      _DetailBookingInspeksiState();
}

class _DetailBookingInspeksiState extends State<DetailBookingInspeksiScreen> {
  final BookingInspeksiService _bookingService = BookingInspeksiService();
  final JadwalPerbaikanService _jadwalService = JadwalPerbaikanService();
  final ApiClient _apiClient = ApiClient();
  final AuthService _authService = AuthService();

  late Future<BookingInspeksiModel> _bookingInspeksiFuture;
  late Future<PelangganModel> _userFuture;
  PelangganModel? _currentUser;

  final Color _primaryColor = const Color(0xFFA11E15);
  final Color _backgroundColor = Colors.white;
  final Color _cardColor = const Color(0xFFF5F5F5);

  bool _isProcessing = false;

  @override
  void initState() {
    super.initState();
    _userFuture = _authService.getCurrentUser();
    _refreshData();
  }

  void _popAndRefresh() {
    if (mounted) {
      Navigator.pop(context, true);
    }
  }

  void _refreshData() {
    setState(() {
      _bookingInspeksiFuture = _bookingService.getBookingInspeksiById(
        widget.bookingInspeksiId,
      );
    });
  }

  Color _getStatusColor(String status) {
    switch (status) {
      // Status Booking Inspeksi
      case 'dalam_antrian':
        return Colors.blueGrey;
      case 'dalam_inspeksi':
        return Colors.blue;
      case 'selesai_inspeksi':
        return Colors.green;
      case 'dibatalkan':
        return Colors.red;

      // Status Jadwal Perbaikan
      case 'menunggu_konfirmasi_perbaikan':
        return Colors.amber;
      case 'melanjutkan_perbaikan':
        return Colors.blue;
      case 'tidak_melanjutkan_perbaikan':
        return Colors.red;
      case 'dalam_perbaikan':
        return Colors.purple;
      case 'menunggu_pembayaran': // [NEW] Status Baru
        return Colors.orange;
      case 'selesai':
        return Colors.teal;

      // Status Perbaikan Jasa
      case 'dikerjakan':
        return Colors.lightBlue;
      case 'perbaikan_selesai':
        return Colors.green;

      // Status Checklist
      case 'baik':
        return Colors.green.shade700;
      case 'perlu_perbaikan':
        return _primaryColor;
      case 'tidak_diperiksa':
        return Colors.grey;

      default:
        return _primaryColor;
    }
  }

  String _getStatusText(String status) {
    switch (status) {
      case 'dalam_antrian':
        return 'DALAM ANTRIAN';
      case 'dalam_inspeksi':
        return 'DALAM INSPEKSI';
      case 'selesai_inspeksi':
        return 'SELESAI INSPEKSI';
      case 'dibatalkan':
        return 'DIBATALKAN';
      case 'menunggu_konfirmasi_perbaikan':
        return 'MENUNGGU KONFIRMASI';
      case 'melanjutkan_perbaikan':
        return 'SIAP DIPERBAIKI';
      case 'tidak_melanjutkan_perbaikan':
        return 'TIDAK DILANJUTKAN';
      case 'dalam_perbaikan':
        return 'SEDANG DIPERBAIKI';
      case 'menunggu_pembayaran':
        return 'MENUNGGU PEMBAYARAN';
      case 'selesai':
        return 'PERBAIKAN SELESAI';
      case 'dikerjakan':
        return 'SEDANG DIKERJAKAN';
      case 'perbaikan_selesai':
        return 'SELESAI';
      case 'baik':
        return 'BAIK';
      case 'perlu_perbaikan':
        return 'PERLU PERBAIKAN';
      case 'tidak_diperiksa':
        return 'TIDAK DIPERIKSA';
      default:
        return status.replaceAll('_', ' ').toUpperCase();
    }
  }

  Future<void> _processLanjutPerbaikan(int jadwalId) async {
    setState(() => _isProcessing = true);
    try {
      await _jadwalService.melanjutkan(jadwalId);

      if (mounted) {
        _popAndRefresh();
        _refreshData();
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text("Konfirmasi perbaikan berhasil. Proses dilanjutkan!"),
            backgroundColor: Colors.green,
          ),
        );
      }
    } catch (e) {
      _showError(e.toString().replaceAll('Exception: ', ''));
    } finally {
      if (mounted) setState(() => _isProcessing = false);
    }
  }

  void _showConfirmBatalDialog(int jadwalId) {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text("Konfirmasi Pembatalan Perbaikan"),
        content: const Text(
          "Yakin tidak ingin melanjutkan perbaikan?\nAnda akan dikenakan biaya inspeksi Rp 200.000 (biaya minimum).",
        ),
        actions: [
          TextButton(
            child: const Text("Kembali"),
            onPressed: () => Navigator.pop(ctx),
          ),
          ElevatedButton(
            style: ElevatedButton.styleFrom(backgroundColor: _primaryColor),
            child: const Text(
              "Bayar & Batal",
              style: TextStyle(color: Colors.white),
            ),
            onPressed: () {
              Navigator.pop(ctx);
              _processBayarInspeksi(jadwalId);
            },
          ),
        ],
      ),
    );
  }

  Future<void> _processBayarInspeksi(int jadwalId) async {
    setState(() => _isProcessing = true);
    final url = '$apiV1EndpointUrl/payment';

    try {
      PelangganModel? user;
      if (_currentUser == null) {
        user = await _userFuture;
        _currentUser = user;
      } else {
        user = _currentUser;
      }

      if (user == null) {
        _showError("Gagal mendapatkan data user untuk pembayaran.");
        return;
      }

      // LANGKAH 1: INISIASI PEMBAYARAN MIDTRANS (Biaya Batal)
      final response = await _apiClient.post(
        url,
        body: {
          'amount': 200000,
          'user_name': user.nama,
          'user_email': user.email,
          'type': 'inspection_cancellation',
          'jadwal_id': jadwalId.toString(),
        },
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        final paymentUrl = data['payment_url'];

        final result = await Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => PaymentWebviewScreen(paymentUrl: paymentUrl),
          ),
        );

        if (result == 'success') {
          await _jadwalService.tidakMelanjutkan(jadwalId);

          _popAndRefresh();
          _refreshData();
          _showError(
            "Pembayaran sukses. Perbaikan dibatalkan dan status diperbarui.",
            isError: false,
          );
        } else {
          _showError("Pembayaran dibatalkan atau gagal. Silakan coba lagi.");
        }
      } else {
        _showError("Gagal inisialisasi pembayaran. Cek respons API.");
      }
    } catch (e) {
      _showError("Error saat memproses pembayaran: $e");
    } finally {
      if (mounted) setState(() => _isProcessing = false);
    }
  }

  // [NEW] Fungsi Pembayaran Total Perbaikan
  Future<void> _processBayarPerbaikan(int totalAmount, int jadwalId) async {
    setState(() => _isProcessing = true);
    // Endpoint pembayaran yang sama
    final url = '$apiV1EndpointUrl/payment';

    try {
      PelangganModel? user;
      if (_currentUser == null) {
        user = await _userFuture;
        _currentUser = user;
      } else {
        user = _currentUser;
      }

      if (user == null) {
        _showError("Gagal mendapatkan data user untuk pembayaran.");
        return;
      }

      // LANGKAH 1: INISIASI PEMBAYARAN MIDTRANS (Total Perbaikan)
      final response = await _apiClient.post(
        url,
        body: {
          'amount': totalAmount,
          'user_name': user.nama,
          'user_email': user.email,
          'type': 'repair_payment', // Tipe transaksi berbeda
          'jadwal_id': jadwalId.toString(),
        },
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        final paymentUrl = data['payment_url'];

        // LANGKAH 2: NAVIGASI KE WEBVIEW
        final result = await Navigator.push(
          context,
          MaterialPageRoute(
            builder: (context) => PaymentWebviewScreen(paymentUrl: paymentUrl),
          ),
        );

        // LANGKAH 3: CEK HASIL DARI WEBVIEW
        if (result == 'success') {
          // Panggil service untuk menandai pembayaran selesai
          await _jadwalService.selesaiPembayaran(jadwalId);

          _popAndRefresh();
          _refreshData();
          _showError(
            "Pembayaran Perbaikan berhasil. Mobil siap diambil!",
            isError: false,
          );
        } else {
          _showError("Pembayaran gagal. Silakan coba lagi.");
        }
      } else {
        _showError("Gagal inisialisasi pembayaran perbaikan. Cek respons API.");
      }
    } catch (e) {
      _showError("Error saat memproses pembayaran perbaikan: $e");
    } finally {
      if (mounted) setState(() => _isProcessing = false);
    }
  }

  void _showError(String msg, {bool isError = true}) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(msg),
          backgroundColor: isError ? Colors.red : Colors.green,
        ),
      );
    }
  }

  String formatRupiah(int? amount) {
    return NumberFormat.currency(
      locale: 'id',
      symbol: 'Rp ',
      decimalDigits: 0,
    ).format(amount ?? 0);
  }

  String formatDate(String? dateStr) {
    if (dateStr == null) return "-";
    try {
      final DateTime date = DateTime.parse(dateStr);
      return DateFormat('dd MMM yyyy, HH:mm').format(date);
    } catch (_) {
      return dateStr;
    }
  }

  // ====================================================================
  // WIDGET BUILDING
  // ====================================================================

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: _backgroundColor,
      appBar: AppBar(
        title: const Text(
          "Rincian Inspeksi",
          style: TextStyle(fontWeight: FontWeight.bold, color: Colors.black),
        ),
        centerTitle: true,
        backgroundColor: _backgroundColor,
        foregroundColor: Colors.black,
        elevation: 0,
        leading: IconButton(
          icon: const Icon(Icons.arrow_back_ios_new),
          onPressed: () => Navigator.pop(context, true),
        ),
      ),
      body: FutureBuilder<BookingInspeksiModel>(
        future: _bookingInspeksiFuture,
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return Center(
              child: CircularProgressIndicator(color: _primaryColor),
            );
          }
          if (snapshot.hasError) {
            return Center(
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Text(
                      "Gagal memuat data:",
                      style: TextStyle(fontWeight: FontWeight.bold),
                    ),
                    Text(snapshot.error.toString()),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: _refreshData,
                      child: const Text("Coba Lagi"),
                    ),
                  ],
                ),
              ),
            );
          }
          if (!snapshot.hasData) {
            return const Center(child: Text("Data tidak ditemukan"));
          }

          final data = snapshot.data!;
          // Total Estimasi Biaya Perbaikan (Hanya Jasa + Sparepart)
          final totalEstimasiPerbaikan =
              data.hasilInspeksiModel?.estimasiBiaya ?? 0;
          // Biaya Final yang harus dibayar (Perbaikan + Inspeksi)
          final totalPembayaranFinal = totalEstimasiPerbaikan + 200000;

          final jadwalStatus =
              data.hasilInspeksiModel?.jadwalPerbaikanModel?.status;

          // Tombol Konfirmasi (Lanjut/Batal)
          final showConfirmationButtons =
              jadwalStatus == 'menunggu_konfirmasi_perbaikan';

          // Tombol Pembayaran Final
          final showFinalPaymentButtons = jadwalStatus == 'menunggu_pembayaran';

          final jadwalId =
              data.hasilInspeksiModel?.jadwalPerbaikanModel?.id ?? 0;

          return Column(
            children: [
              Expanded(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.only(bottom: 20),
                  child: Column(
                    children: [
                      _buildHeader(data),
                      Padding(
                        padding: const EdgeInsets.all(16.0),
                        child: Column(
                          children: [
                            _buildInspeksiStatusCard(data),
                            const SizedBox(height: 16),
                            if (data.hasilInspeksiModel?.jadwalPerbaikanModel !=
                                null)
                              _buildJadwalPerbaikanCard(data),
                            const SizedBox(height: 16),
                            if (data.hasilInspeksiModel != null)
                              _buildHasilInspeksiCard(data),
                            const SizedBox(height: 16),
                            if (data.hasilInspeksiModel?.jadwalPerbaikanModel !=
                                null)
                              _buildSkemaPerbaikanSection(data),
                            const SizedBox(height: 16),
                            if (data.hasilInspeksiModel != null)
                              _buildChecklistSection(data),
                          ],
                        ),
                      ),
                    ],
                  ),
                ),
              ),
              if (showConfirmationButtons)
                _buildKonfirmasiButtons(totalEstimasiPerbaikan, jadwalId),
              if (showFinalPaymentButtons)
                _buildFinalPaymentButtons(totalPembayaranFinal, jadwalId),
            ],
          );
        },
      ),
    );
  }

  Widget _rowDetailHeader(IconData icon, String label, String value) {
    return Row(
      children: [
        Icon(icon, size: 14, color: Colors.white70),
        const SizedBox(width: 8),
        Text(
          "$label: ",
          style: const TextStyle(fontSize: 12, color: Colors.white70),
        ),
        Expanded(
          child: Text(
            value,
            style: const TextStyle(fontSize: 12, color: Colors.white),
            overflow: TextOverflow.ellipsis,
          ),
        ),
      ],
    );
  }

  // Ganti _buildActionButtons menjadi _buildKonfirmasiButtons
  Widget _buildKonfirmasiButtons(int totalEstimasiPerbaikan, int jadwalId) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            blurRadius: 10,
            offset: const Offset(0, -3),
            color: Colors.black12,
          ),
        ],
      ),
      child: SafeArea(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisSize: MainAxisSize.min,
          children: [
            Row(
              children: [
                const Icon(
                  Icons.report_problem_outlined,
                  color: Colors.amber,
                  size: 20,
                ),
                const SizedBox(width: 8),
                const Text(
                  "Konfirmasi Perbaikan",
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
              ],
            ),
            const Divider(height: 16),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  "Total Estimasi Biaya Perbaikan:",
                  style: TextStyle(
                    color: Colors.black87,
                    fontWeight: FontWeight.w500,
                  ),
                ),
                Text(
                  formatRupiah(totalEstimasiPerbaikan),
                  style: TextStyle(
                    color: _primaryColor,
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton(
                    onPressed: _isProcessing
                        ? null
                        : () => _showConfirmBatalDialog(jadwalId),
                    style: OutlinedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      side: const BorderSide(color: Colors.red),
                    ),
                    child: const Text(
                      "Tidak Lanjut (Bayar Inspeksi)",
                      textAlign: TextAlign.center,
                      style: TextStyle(
                        fontWeight: FontWeight.bold,
                        color: Colors.red,
                        fontSize: 12,
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  flex: 2,
                  child: ElevatedButton(
                    onPressed: _isProcessing
                        ? null
                        : () => _processLanjutPerbaikan(jadwalId),
                    style: ElevatedButton.styleFrom(
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      backgroundColor: Colors.green,
                      foregroundColor: Colors.white,
                    ),
                    child: _isProcessing
                        ? const SizedBox(
                            height: 20,
                            width: 20,
                            child: CircularProgressIndicator(
                              strokeWidth: 2,
                              color: Colors.white,
                            ),
                          )
                        : const Text(
                            "Lanjut Perbaikan",
                            style: TextStyle(fontWeight: FontWeight.bold),
                          ),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  // [NEW] Widget untuk Pembayaran Final Perbaikan
  Widget _buildFinalPaymentButtons(int totalPembayaranFinal, int jadwalId) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        boxShadow: [
          BoxShadow(
            blurRadius: 10,
            offset: const Offset(0, -3),
            color: Colors.black12,
          ),
        ],
      ),
      child: SafeArea(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          mainAxisSize: MainAxisSize.min,
          children: [
            const Row(
              children: [
                Icon(Icons.payment, color: Colors.green, size: 20),
                SizedBox(width: 8),
                Text(
                  "Total Tagihan Final",
                  style: TextStyle(
                    fontWeight: FontWeight.bold,
                    fontSize: 16,
                    color: Colors.black87,
                  ),
                ),
              ],
            ),
            const Divider(height: 16),

            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      "Total Biaya Perbaikan & Inspeksi:",
                      style: TextStyle(color: Colors.black54),
                    ),
                    Text(
                      "Termasuk Biaya Inspeksi (Rp 200.000)",
                      style: TextStyle(fontSize: 10, color: Colors.grey),
                    ),
                  ],
                ),
                Text(
                  formatRupiah(totalPembayaranFinal),
                  style: TextStyle(
                    color: _primaryColor,
                    fontWeight: FontWeight.bold,
                    fontSize: 18,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 16),

            // Tombol Bayar
            SizedBox(
              width: double.infinity,
              child: ElevatedButton(
                onPressed: _isProcessing
                    ? null
                    : () => _processBayarPerbaikan(
                        totalPembayaranFinal,
                        jadwalId,
                      ),
                style: ElevatedButton.styleFrom(
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  backgroundColor: _primaryColor,
                  foregroundColor: Colors.white,
                ),
                child: _isProcessing
                    ? const SizedBox(
                        height: 20,
                        width: 20,
                        child: CircularProgressIndicator(
                          strokeWidth: 2,
                          color: Colors.white,
                        ),
                      )
                    : const Text(
                        "Bayar Sekarang",
                        style: TextStyle(fontWeight: FontWeight.bold),
                      ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  // ... (sisa kode _buildInspeksiStatusCard, _buildJadwalPerbaikanCard, dll.)

  Widget _buildInspeksiStatusCard(BookingInspeksiModel data) {
    final statusColor = _getStatusColor(data.status);
    final statusText = _getStatusText(data.status);

    return Card(
      color: _cardColor,
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(15),
        side: BorderSide(color: Colors.grey.shade200),
      ),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              "Detail Inspeksi",
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: _primaryColor,
              ),
            ),
            Divider(height: 25, color: Colors.grey.shade300),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  "Status Inspeksi",
                  style: TextStyle(
                    color: Colors.black54,
                    fontWeight: FontWeight.w500,
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 12,
                    vertical: 6,
                  ),
                  decoration: BoxDecoration(
                    color: statusColor.withOpacity(0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    statusText,
                    style: TextStyle(
                      color: statusColor,
                      fontWeight: FontWeight.bold,
                      fontSize: 12,
                    ),
                  ),
                ),
              ],
            ),
            Divider(height: 25, color: Colors.grey.shade300),
            _rowDetail(
              Icons.calendar_today,
              "Jadwal Inspeksi",
              formatDate(data.jadwalInspeksi),
            ),
            const SizedBox(height: 10),
            _rowDetail(Icons.notes, "Keluhan Awal", data.keluhan, isBold: true),
          ],
        ),
      ),
    );
  }

  Widget _buildJadwalPerbaikanCard(BookingInspeksiModel data) {
    final jadwal = data.hasilInspeksiModel?.jadwalPerbaikanModel;
    if (jadwal == null) return const SizedBox();

    final statusPerbaikan = _getStatusText(jadwal.status);
    final mekanikNama = jadwal.mekanikModel.nama;

    final tglMulai = jadwal.tanggalMulai != null
        ? formatDate(jadwal.tanggalMulai!)
        : '-';
    final tglSelesai = jadwal.tanggalSelesai != null
        ? formatDate(jadwal.tanggalSelesai!)
        : '-';

    final statusColor = _getStatusColor(jadwal.status);

    return Card(
      color: _cardColor,
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(15),
        side: BorderSide(color: Colors.grey.shade200),
      ),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              "Jadwal Perbaikan",
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: _primaryColor,
              ),
            ),
            Divider(height: 25, color: Colors.grey.shade300),
            _rowDetail(
              Icons.engineering_outlined,
              "Mekanik",
              mekanikNama,
              isBold: true,
            ),
            const SizedBox(height: 10),
            _rowDetail(Icons.play_circle_outline, "Mulai", tglMulai),
            const SizedBox(height: 10),
            _rowDetail(Icons.check_circle_outline, "Selesai", tglSelesai),
            const SizedBox(height: 20),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text(
                  "Status Perbaikan:",
                  style: TextStyle(
                    fontWeight: FontWeight.w500,
                    color: Colors.black54,
                  ),
                ),
                Container(
                  padding: const EdgeInsets.symmetric(
                    horizontal: 12,
                    vertical: 6,
                  ),
                  decoration: BoxDecoration(
                    color: statusColor.withOpacity(0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    statusPerbaikan,
                    style: TextStyle(
                      color: statusColor,
                      fontWeight: FontWeight.bold,
                      fontSize: 12,
                    ),
                  ),
                ),
              ],
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHasilInspeksiCard(BookingInspeksiModel data) {
    final hasil = data.hasilInspeksiModel;
    if (hasil == null) return const SizedBox();
    return Card(
      color: _cardColor,
      elevation: 2,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(15),
        side: BorderSide(color: Colors.grey.shade200),
      ),
      child: Padding(
        padding: const EdgeInsets.all(20.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              "Ringkasan Perbaikan & Biaya",
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
                color: _primaryColor,
              ),
            ),
            const SizedBox(height: 20),
            Row(
              children: [
                Expanded(
                  child: _infoBox(
                    Icons.monetization_on_outlined,
                    "Estimasi Biaya",
                    formatRupiah(hasil.estimasiBiaya),
                    _primaryColor,
                  ),
                ),
                const SizedBox(width: 15),
                Expanded(
                  child: _infoBox(
                    Icons.timer_outlined,
                    "Durasi",
                    "${hasil.estimasiDurasi} Jam",
                    Colors.blueGrey,
                  ),
                ),
              ],
            ),
            const SizedBox(height: 20),
            const Text(
              "Catatan Mekanik:",
              style: TextStyle(
                fontWeight: FontWeight.bold,
                color: Colors.black87,
              ),
            ),
            const SizedBox(height: 6),
            Container(
              padding: const EdgeInsets.all(12),
              decoration: BoxDecoration(
                color: Colors.white,
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: Colors.grey.shade300),
              ),
              child: Text(
                hasil.catatan ?? "-",
                style: const TextStyle(height: 1.5),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildSkemaPerbaikanSection(BookingInspeksiModel data) {
    final jadwal = data.hasilInspeksiModel?.jadwalPerbaikanModel;
    final daftarJasa = jadwal?.perbaikanJasaModel;

    if (daftarJasa == null || daftarJasa.isEmpty) {
      return const SizedBox();
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          "Rincian Pengerjaan & Sparepart",
          style: TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.bold,
            color: _primaryColor,
          ),
        ),
        const SizedBox(height: 15),
        ListView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          itemCount: daftarJasa.length,
          itemBuilder: (context, index) {
            final jasaItem = daftarJasa[index];
            final spareparts = jasaItem.perbaikanJasaSparepartModel;
            final hasSparepart = spareparts.isNotEmpty;

            final jasaStatus = jasaItem.status;
            final statusColor = _getStatusColor(jasaStatus);
            final statusText = _getStatusText(jasaStatus);

            return Card(
              color: _backgroundColor,
              elevation: 2,
              margin: const EdgeInsets.only(bottom: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
                side: BorderSide(color: Colors.grey.shade200),
              ),
              child: Padding(
                padding: const EdgeInsets.all(16.0),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Container(
                          padding: const EdgeInsets.all(8),
                          decoration: BoxDecoration(
                            color: statusColor.withOpacity(0.1),
                            borderRadius: BorderRadius.circular(8),
                          ),
                          child: Icon(
                            jasaStatus == 'selesai' ||
                                    jasaStatus == 'perbaikan_selesai'
                                ? Icons.check_circle_outline
                                : Icons.handyman_outlined,
                            color: statusColor,
                            size: 20,
                          ),
                        ),
                        const SizedBox(width: 12),
                        Expanded(
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                jasaItem.jasaModel.nama,
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 16,
                                ),
                              ),
                              const SizedBox(height: 4),
                              Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 8,
                                  vertical: 2,
                                ),
                                decoration: BoxDecoration(
                                  color: statusColor.withOpacity(0.15),
                                  borderRadius: BorderRadius.circular(10),
                                ),
                                child: Text(
                                  statusText,
                                  style: TextStyle(
                                    color: statusColor,
                                    fontSize: 10,
                                    fontWeight: FontWeight.w600,
                                  ),
                                ),
                              ),
                            ],
                          ),
                        ),
                        Text(
                          formatRupiah(jasaItem.biaya),
                          style: const TextStyle(
                            fontWeight: FontWeight.bold,
                            fontSize: 14,
                          ),
                        ),
                      ],
                    ),
                    if (hasSparepart) ...[
                      Padding(
                        padding: const EdgeInsets.symmetric(vertical: 12),
                        child: Divider(color: Colors.grey.shade300, height: 1),
                      ),
                      const Text(
                        "Sparepart Digunakan:",
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w600,
                          color: Colors.black54,
                        ),
                      ),
                      const SizedBox(height: 8),
                    ],
                    if (hasSparepart)
                      ListView.builder(
                        shrinkWrap: true,
                        physics: const NeverScrollableScrollPhysics(),
                        itemCount: spareparts.length,
                        itemBuilder: (ctx, spIndex) {
                          final partItem = spareparts[spIndex];
                          return Padding(
                            padding: const EdgeInsets.only(bottom: 8.0),
                            child: Row(
                              children: [
                                const Icon(
                                  Icons.settings_input_component,
                                  size: 16,
                                  color: Colors.orange,
                                ),
                                const SizedBox(width: 8),
                                Expanded(
                                  child: Text(
                                    "${partItem.sparepartModel?.nama} (${partItem.jumlah}x)",
                                    style: const TextStyle(fontSize: 13),
                                  ),
                                ),
                                Text(
                                  formatRupiah(partItem.totalHarga),
                                  style: TextStyle(
                                    fontSize: 13,
                                    color: Colors.grey[800],
                                  ),
                                ),
                              ],
                            ),
                          );
                        },
                      ),
                  ],
                ),
              ),
            );
          },
        ),
      ],
    );
  }

  Widget _buildChecklistSection(BookingInspeksiModel data) {
    var checklists = data.hasilInspeksiModel?.daftarHasilChecklistModel;
    if (checklists == null || checklists.isEmpty) {
      return Card(
        color: _cardColor,
        elevation: 2,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(15),
          side: BorderSide(color: Colors.grey.shade200),
        ),
        child: Padding(
          padding: const EdgeInsets.all(20.0),
          child: Text(
            "Data detail pengecekan (checklist) belum tersedia atau kosong.",
            style: TextStyle(color: Colors.grey[700]),
          ),
        ),
      );
    }

    checklists.sort((a, b) => (a.status == 'perlu_perbaikan') ? -1 : 1);

    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          "Detail Pengecekan",
          style: TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.bold,
            color: _primaryColor,
          ),
        ),
        const SizedBox(height: 15),
        ListView.builder(
          shrinkWrap: true,
          physics: const NeverScrollableScrollPhysics(),
          itemCount: checklists.length,
          itemBuilder: (context, index) {
            final item = checklists[index];
            final status = item.status.toLowerCase();
            final isRusak = status == 'perlu_perbaikan';
            final isTidakDiperiksa = status == 'tidak_diperiksa';

            Color tileColor;
            IconData leadingIcon;
            String statusText = _getStatusText(status);
            Color iconColor;
            Color borderColor;

            if (isRusak) {
              tileColor = _primaryColor.withOpacity(0.05);
              iconColor = _primaryColor;
              leadingIcon = Icons.build_circle_outlined;
              borderColor = _primaryColor.withOpacity(0.5);
            } else if (isTidakDiperiksa) {
              tileColor = Colors.grey.shade100;
              iconColor = Colors.blueGrey;
              leadingIcon = Icons.remove_circle_outline;
              borderColor = Colors.grey.shade300;
            } else {
              tileColor = Colors.green.shade50;
              iconColor = Colors.green;
              leadingIcon = Icons.check_circle_outline;
              borderColor = Colors.green.withOpacity(0.3);
            }

            return Card(
              color: tileColor,
              elevation: 0,
              margin: const EdgeInsets.only(bottom: 12),
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(12),
                side: BorderSide(color: borderColor, width: 1),
              ),
              child: ListTile(
                leading: Icon(leadingIcon, color: iconColor),
                title: Text(
                  item.checklistItemModel.nama,
                  style: const TextStyle(fontWeight: FontWeight.bold),
                ),
                subtitle: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(statusText),
                    if (item.catatan != null && item.catatan!.isNotEmpty)
                      Padding(
                        padding: const EdgeInsets.only(top: 4.0),
                        child: Text(
                          "Catatan: ${item.catatan!}",
                          style: TextStyle(
                            fontSize: 12,
                            color: isRusak ? _primaryColor : Colors.black87,
                            fontStyle: FontStyle.italic,
                          ),
                        ),
                      ),
                  ],
                ),
              ),
            );
          },
        ),
      ],
    );
  }

  Widget _rowDetail(
    IconData icon,
    String label,
    String value, {
    bool isBold = false,
  }) {
    return Row(
      children: [
        Icon(icon, size: 20, color: Colors.black54),
        const SizedBox(width: 10),
        SizedBox(
          width: 80,
          child: Text(label, style: const TextStyle(color: Colors.black54)),
        ),
        const Text(": "),
        Expanded(
          child: Text(
            value,
            style: TextStyle(
              fontWeight: isBold ? FontWeight.bold : FontWeight.normal,
            ),
          ),
        ),
      ],
    );
  }

  Widget _infoBox(IconData icon, String title, String value, Color color) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(15),
        border: Border.all(color: color.withOpacity(0.3)),
      ),
      child: Column(
        children: [
          Icon(icon, color: color, size: 28),
          const SizedBox(height: 10),
          Text(
            title,
            style: const TextStyle(fontWeight: FontWeight.bold, fontSize: 13),
          ),
          const SizedBox(height: 6),
          Text(
            value,
            style: const TextStyle(fontSize: 14, fontWeight: FontWeight.w500),
          ),
        ],
      ),
    );
  }

  Widget _buildHeader(BookingInspeksiModel data) {
    final k = data.kendaraanModel;
    return Container(
      width: double.infinity,
      padding: const EdgeInsets.only(top: 10, bottom: 25, left: 16, right: 16),
      decoration: BoxDecoration(
        color: _primaryColor,
        borderRadius: const BorderRadius.only(
          bottomLeft: Radius.circular(30),
          bottomRight: Radius.circular(30),
        ),
      ),
      child: Column(
        children: [
          Container(
            width: 150,
            height: 100,
            decoration: BoxDecoration(
              borderRadius: BorderRadius.circular(15),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.3),
                  blurRadius: 10,
                  offset: const Offset(0, 5),
                ),
              ],
            ),
            child: ClipRRect(
              borderRadius: BorderRadius.circular(15),
              child: k.fotoUrl.isNotEmpty
                  ? Image.network(
                      k.fotoUrl,
                      fit: BoxFit.cover,
                      errorBuilder: (ctx, err, stack) => const Icon(
                        Icons.directions_car,
                        size: 50,
                        color: Colors.black12,
                      ),
                    )
                  : const Icon(
                      Icons.directions_car,
                      size: 50,
                      color: Colors.black12,
                    ),
            ),
          ),
          const SizedBox(height: 15),
          Text(
            "${k.merek} ${k.model}",
            style: const TextStyle(
              fontSize: 22,
              fontWeight: FontWeight.bold,
              color: Colors.white,
            ),
          ),
          const SizedBox(height: 5),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
            decoration: BoxDecoration(
              color: Colors.white24,
              borderRadius: BorderRadius.circular(12),
            ),
            child: Text(
              k.nomorPlat,
              style: const TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w600,
                color: Colors.white,
              ),
            ),
          ),
          const SizedBox(height: 10),
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 16.0),
            child: Column(
              children: [
                _rowDetailHeader(Icons.calendar_today, "Tahun", k.tahun),
                _rowDetailHeader(Icons.settings, "Mesin", k.nomorMesin),
                _rowDetailHeader(Icons.numbers, "Rangka", k.nomorRangka),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
