import 'package:flutter/material.dart';
import 'package:frontend/models/booking_inspeksi_model.dart';
import 'package:frontend/screens/detail_booking_inspeksi_screen.dart';
import 'package:frontend/services/booking_inspeksi_service.dart';
import 'package:intl/intl.dart';

class DaftarBookingInspeksiScreen extends StatefulWidget {
  const DaftarBookingInspeksiScreen({super.key});

  @override
  State<DaftarBookingInspeksiScreen> createState() =>
      _DaftarBookingInspeksiScreenState();
}

class _DaftarBookingInspeksiScreenState
    extends State<DaftarBookingInspeksiScreen> {
  final BookingInspeksiService _bookingService = BookingInspeksiService();
  late Future<List<BookingInspeksiModel>> _bookingFuture;

  final Color _primaryColor = const Color(0xFFA11E15);

  @override
  void initState() {
    super.initState();
    _refreshData();
  }

  void _refreshData() {
    setState(() {
      _bookingFuture = _bookingService.getSemuaBookingInspeksi();
    });
  }

  // Helper untuk mendapatkan status yang paling relevan
  ({String statusKey, String displayStatus, Color color}) _getRelevantStatus(
    BookingInspeksiModel booking,
  ) {
    final perbaikanStatus =
        booking.hasilInspeksiModel?.jadwalPerbaikanModel?.status;

    if (perbaikanStatus != null) {
      switch (perbaikanStatus.toLowerCase()) {
        case 'menunggu_konfirmasi_perbaikan':
          return (
            statusKey: 'menunggu_konfirmasi_perbaikan',
            displayStatus: 'Menunggu Konfirmasi',
            color: Colors.amber,
          );
        case 'melanjutkan_perbaikan':
          return (
            statusKey: 'melanjutkan_perbaikan',
            displayStatus: 'Siap Perbaikan',
            color: Colors.blue,
          );
        case 'tidak_melanjutkan_perbaikan':
          return (
            statusKey: 'tidak_melanjutkan_perbaikan',
            displayStatus: 'Tidak Dilanjutkan',
            color: Colors.red,
          );
        case 'dalam_perbaikan':
          return (
            statusKey: 'dalam_perbaikan',
            displayStatus: 'Dalam Perbaikan',
            color: Colors.lightBlue,
          );
        case 'menunggu_pembayaran': // [NEW] Status Jadwal Perbaikan
          return (
            statusKey: 'menunggu_pembayaran',
            displayStatus: 'Menunggu Pembayaran',
            color: Colors.orange,
          );
        case 'selesai':
          return (
            statusKey: 'selesai',
            displayStatus: 'Selesai Perbaikan',
            color: Colors.teal, // Menggunakan Teal untuk selesai perbaikan
          );
      }
    }

    // 2. Jika tidak ada status perbaikan, gunakan Status Booking Inspeksi
    switch (booking.status.toLowerCase()) {
      case 'dalam_antrian':
        return (
          statusKey: 'dalam_antrian',
          displayStatus: 'Dalam Antrian',
          color: Colors.orange,
        );
      case 'dalam_inspeksi':
        return (
          statusKey: 'dalam_inspeksi',
          displayStatus: 'Dalam Inspeksi',
          color: Colors.blue,
        );
      case 'selesai_inspeksi':
        return (
          statusKey: 'selesai_inspeksi',
          displayStatus: 'Inspeksi Selesai',
          color: Colors.green,
        );
      case 'dibatalkan':
        return (
          statusKey: 'dibatalkan',
          displayStatus: 'Dibatalkan',
          color: Colors.red,
        );
      default:
        return (
          statusKey: 'tidak_diketahui',
          displayStatus: 'Tidak Diketahui',
          color: Colors.grey,
        );
    }
  }

  String _formatDate(String dateString) {
    try {
      final DateTime date = DateTime.parse(dateString);
      return DateFormat('dd MMM yyyy, HH:mm').format(date);
    } catch (e) {
      return dateString;
    }
  }

  void _navigateToDetail(int bookingId) async {
    final shouldRefresh = await Navigator.push(
      context,
      MaterialPageRoute(
        builder: (context) =>
            DetailBookingInspeksiScreen(bookingInspeksiId: bookingId),
      ),
    );

    if (shouldRefresh == true) {
      _refreshData();
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text(
          'Daftar Pesanan',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
        backgroundColor: Colors.white,
        elevation: 0,
        automaticallyImplyLeading: false,
      ),
      body: RefreshIndicator(
        onRefresh: () async => _refreshData(),
        color: _primaryColor,
        child: FutureBuilder<List<BookingInspeksiModel>>(
          future: _bookingFuture,
          builder: (context, snapshot) {
            if (snapshot.connectionState == ConnectionState.waiting) {
              return Center(
                child: CircularProgressIndicator(color: _primaryColor),
              );
            }

            if (snapshot.hasError) {
              return Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    const Icon(
                      Icons.error_outline,
                      color: Colors.red,
                      size: 48,
                    ),
                    const SizedBox(height: 16),
                    Text(
                      'Terjadi kesalahan memuat data: ${snapshot.error.toString()}',
                      textAlign: TextAlign.center,
                      style: TextStyle(color: Colors.grey[600]),
                    ),
                    const SizedBox(height: 16),
                    ElevatedButton(
                      onPressed: _refreshData,
                      style: ElevatedButton.styleFrom(
                        backgroundColor: _primaryColor,
                      ),
                      child: const Text(
                        'Coba Lagi',
                        style: TextStyle(color: Colors.white),
                      ),
                    ),
                  ],
                ),
              );
            }

            if (!snapshot.hasData || snapshot.data!.isEmpty) {
              return Center(
                child: Column(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Icon(Icons.history, size: 64, color: Colors.grey[300]),
                    const SizedBox(height: 16),
                    const Text(
                      'Belum ada pesanan.',
                      style: TextStyle(fontSize: 16, color: Colors.grey),
                    ),
                  ],
                ),
              );
            }

            final bookings = snapshot.data!;

            return ListView.builder(
              padding: const EdgeInsets.all(16.0),
              itemCount: bookings.length,
              itemBuilder: (context, index) {
                return _buildBookingCard(bookings[index]);
              },
            );
          },
        ),
      ),
    );
  }

  Widget _buildBookingCard(BookingInspeksiModel booking) {
    final statusInfo = _getRelevantStatus(booking);
    final statusColor = statusInfo.color;
    final displayStatus = statusInfo.displayStatus;
    final statusKey = statusInfo.statusKey;

    String statusDetailText = '';
    IconData statusDetailIcon = Icons.info_outline;
    Color statusDetailColor = Colors.grey.shade600;

    // Logika Detail Status
    if (statusKey == 'dalam_antrian') {
      statusDetailText = 'Menunggu giliran inspeksi';
      statusDetailIcon = Icons.access_time;
      statusDetailColor = Colors.orange;
    } else if (statusKey == 'menunggu_konfirmasi_perbaikan') {
      statusDetailText = 'Menunggu persetujuan perbaikan';
      statusDetailIcon = Icons.confirmation_number_outlined;
      statusDetailColor = Colors.amber;
    } else if (statusKey == 'dalam_perbaikan') {
      final mekanik =
          booking.hasilInspeksiModel?.jadwalPerbaikanModel?.mekanikModel.nama;
      statusDetailText = 'Ditangani oleh: ${mekanik ?? 'Mekanik'}';
      statusDetailIcon = Icons.construction;
      statusDetailColor = Colors.lightBlue;
    } else if (statusKey == 'menunggu_pembayaran') {
      // [NEW] Detail Status
      final total = booking.hasilInspeksiModel?.estimasiBiaya ?? 0;
      statusDetailText =
          'Tagihan final siap: Rp ${NumberFormat("#,##0").format(total + 200000)}';
      statusDetailIcon = Icons.receipt_long;
      statusDetailColor = Colors.orange;
    } else if (statusKey == 'selesai_inspeksi' &&
        booking.hasilInspeksiModel != null) {
      statusDetailText = 'Inspeksi selesai, menunggu proses perbaikan';
      statusDetailIcon = Icons.assignment_turned_in_outlined;
      statusDetailColor = Colors.green;
    } else if (statusKey == 'selesai') {
      statusDetailText = 'Perbaikan selesai, mobil siap diambil';
      statusDetailIcon = Icons.check_circle_outline;
      statusDetailColor = Colors.teal;
    } else if (statusKey == 'dibatalkan' ||
        statusKey == 'tidak_melanjutkan_perbaikan') {
      statusDetailText = 'Dibatalkan atau tidak dilanjutkan';
      statusDetailIcon = Icons.cancel;
      statusDetailColor = Colors.red;
    }

    return Card(
      color: Colors.white,
      elevation: 0,
      shadowColor: Colors.black.withOpacity(0.05),
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.circular(12),
        side: BorderSide(color: Colors.grey.shade300, width: 1),
      ),
      margin: const EdgeInsets.only(bottom: 16),
      child: Material(
        color: Colors.transparent,
        child: InkWell(
          borderRadius: BorderRadius.circular(12),
          onTap: () => _navigateToDetail(booking.id),
          child: Padding(
            padding: const EdgeInsets.all(12.0),
            child: Row(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                ClipRRect(
                  borderRadius: BorderRadius.circular(8.0),
                  child: Image.network(
                    booking.kendaraanModel.fotoUrl,
                    width: 85,
                    height: 85,
                    fit: BoxFit.cover,
                    errorBuilder: (context, error, stackTrace) {
                      return Container(
                        width: 85,
                        height: 85,
                        color: Colors.grey[200],
                        child: const Icon(
                          Icons.broken_image,
                          color: Colors.grey,
                        ),
                      );
                    },
                    loadingBuilder: (context, child, loadingProgress) {
                      if (loadingProgress == null) return child;
                      return Container(
                        width: 85,
                        height: 85,
                        color: Colors.grey[100],
                        child: Center(
                          child: CircularProgressIndicator(
                            color: _primaryColor,
                            strokeWidth: 2,
                          ),
                        ),
                      );
                    },
                  ),
                ),
                const SizedBox(width: 12),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Expanded(
                            child: Text(
                              "${booking.kendaraanModel.merek} ${booking.kendaraanModel.model}",
                              style: const TextStyle(
                                fontSize: 16,
                                fontWeight: FontWeight.bold,
                              ),
                              maxLines: 1,
                              overflow: TextOverflow.ellipsis,
                            ),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(
                              horizontal: 12,
                              vertical: 4,
                            ),
                            decoration: BoxDecoration(
                              color: statusColor.withOpacity(0.1),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text(
                              displayStatus,
                              style: TextStyle(
                                color: statusColor,
                                fontWeight: FontWeight.bold,
                                fontSize: 10,
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 4),
                      Row(
                        children: [
                          Icon(
                            Icons.calendar_today,
                            size: 14,
                            color: Colors.grey[600],
                          ),
                          const SizedBox(width: 4),
                          Text(
                            _formatDate(booking.jadwalInspeksi.toString()),
                            style: TextStyle(
                              color: Colors.grey[600],
                              fontSize: 12,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 6),
                      Text(
                        booking.kendaraanModel.nomorPlat,
                        style: TextStyle(
                          fontSize: 14,
                          fontWeight: FontWeight.bold,
                          color: _primaryColor,
                        ),
                      ),
                      // Tampilkan detail status yang relevan
                      if (statusDetailText.isNotEmpty)
                        Padding(
                          padding: const EdgeInsets.only(top: 8.0),
                          child: Row(
                            children: [
                              Icon(
                                statusDetailIcon,
                                size: 14,
                                color: statusDetailColor,
                              ),
                              const SizedBox(width: 4),
                              Expanded(
                                child: Text(
                                  statusDetailText,
                                  style: TextStyle(
                                    fontSize: 12,
                                    color: statusDetailColor,
                                    fontStyle: FontStyle.italic,
                                  ),
                                  overflow: TextOverflow.ellipsis,
                                ),
                              ),
                            ],
                          ),
                        ),
                    ],
                  ),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}
