import 'package:flutter/material.dart';
import 'package:frontend/components/bottom_navigation_bar.dart';
import 'package:frontend/models/jasa_model.dart';
import 'package:frontend/models/pelanggan_model.dart';
import 'package:frontend/screens/buat_booking_inspeksi_screen.dart';
import 'package:frontend/screens/daftar_booking_inspeksi_screen.dart';
import 'package:frontend/screens/detail_jasa_screen.dart';
import 'package:frontend/screens/menu_screen.dart';
import 'package:frontend/screens/profil_screen.dart';
import 'package:frontend/services/auth_service.dart';
import 'package:frontend/services/jasa_service.dart';

class BerandaScreen extends StatefulWidget {
  const BerandaScreen({super.key});

  @override
  State<BerandaScreen> createState() => BerandaScreenState();
}

class BerandaScreenState extends State<BerandaScreen> {
  int _selectedIndex = 0;

  final JasaService _jasaService = JasaService();
  final AuthService _authService = AuthService();

  late Future<PelangganModel> _pelangganFuture;
  late Future<List<JasaModel>> _jasaFuture;

  @override
  void initState() {
    super.initState();
    _loadData();
  }

  Future<void> _loadData() async {
    final newPelangganFuture = _authService.getCurrentUser();
    final newJasaFuture = _jasaService.getSemuaJasa();

    if (mounted) {
      setState(() {
        _pelangganFuture = newPelangganFuture;
        _jasaFuture = newJasaFuture;
      });
    }
  }

  Future<void> _showLogoutConfirmation(BuildContext parentContext) async {
    return showDialog<void>(
      context: parentContext,
      builder: (BuildContext dialogContext) {
        return AlertDialog(
          title: const Text('Keluar Aplikasi?'),
          content: const Text('Anda harus login kembali untuk masuk.'),
          actions: <Widget>[
            TextButton(
              onPressed: () => Navigator.of(dialogContext).pop(),
              child: const Text('Batal', style: TextStyle(color: Colors.grey)),
            ),
            TextButton(
              onPressed: () async {
                Navigator.of(dialogContext).pop();

                try {
                  await _authService.logout();
                } catch (e) {
                  if (parentContext.mounted) {
                    ScaffoldMessenger.of(
                      parentContext,
                    ).showSnackBar(SnackBar(content: Text('Gagal logout')));
                  }
                  return;
                }

                if (parentContext.mounted) {
                  Navigator.of(parentContext).pushAndRemoveUntil(
                    MaterialPageRoute(builder: (context) => const MenuScreen()),
                    (route) => false,
                  );
                }
              },
              child: const Text(
                'Ya, Keluar',
                style: TextStyle(color: Colors.red),
              ),
            ),
          ],
        );
      },
    );
  }

  void _onItemTapped(int index) {
    setState(() {
      _selectedIndex = index;
    });
  }

  @override
  Widget build(BuildContext context) {
    final List<Widget> pages = [
      _buildHomeContent(),
      const DaftarBookingInspeksiScreen(),
      const ProfilScreen(),
    ];

    return Scaffold(
      backgroundColor: Colors.white,
      body: pages[_selectedIndex],
      bottomNavigationBar: CustomBottomNavigationBar(
        selectedIndex: _selectedIndex,
        onItemTapped: _onItemTapped,
      ),
    );
  }

  Widget _buildHomeContent() {
    return RefreshIndicator(
      onRefresh: _loadData,
      color: const Color(0xFFA11E15),
      child: SafeArea(
        child: SingleChildScrollView(
          physics: const AlwaysScrollableScrollPhysics(),
          padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 20),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              FutureBuilder<PelangganModel>(
                future: _pelangganFuture,
                builder: (context, snapshot) {
                  String displayName = "Memuat...";
                  String? fotoUrl;

                  if (snapshot.connectionState == ConnectionState.done) {
                    if (snapshot.hasData) {
                      displayName = snapshot.data!.nama;
                      fotoUrl = snapshot.data!.fotoUrl;
                    } else if (snapshot.hasError) {
                      displayName = "Tamu";
                    }
                  }

                  return Row(
                    children: [
                      GestureDetector(
                        onTap: () async {
                          await Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (context) => const ProfilScreen(),
                            ),
                          );
                          _loadData();
                        },
                        child: CircleAvatar(
                          radius: 25,
                          backgroundColor: Colors.grey[300],
                          backgroundImage: fotoUrl != null
                              ? NetworkImage(fotoUrl)
                              : null,
                          child: fotoUrl != null
                              ? null
                              : const Icon(
                                  Icons.person,
                                  color: Colors.grey,
                                  size: 30,
                                ),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            "Selamat Datang!",
                            style: TextStyle(color: Colors.grey, fontSize: 14),
                          ),
                          Text(
                            displayName,
                            style: const TextStyle(
                              fontWeight: FontWeight.bold,
                              fontSize: 16,
                            ),
                          ),
                        ],
                      ),
                      const Spacer(),
                      IconButton(
                        onPressed: () => _showLogoutConfirmation(context),
                        icon: const Icon(
                          Icons.logout_rounded,
                          color: Color(0xFFA11E15),
                        ),
                        tooltip: 'Keluar',
                      ),
                    ],
                  );
                },
              ),
              const SizedBox(height: 24),
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: const Color(0xFFA11E15),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Row(
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          const Text(
                            'Butuh Perbaikan Mobil Diesel?',
                            style: TextStyle(
                              color: Colors.white,
                              fontSize: 22,
                              fontWeight: FontWeight.bold,
                            ),
                          ),
                          const SizedBox(height: 16),
                          ElevatedButton(
                            onPressed: () {
                              Navigator.push(
                                context,
                                MaterialPageRoute(
                                  builder: (context) =>
                                      const BuatBookingInspeksiScreen(),
                                ),
                              );
                            },
                            style: ElevatedButton.styleFrom(
                              backgroundColor: Colors.white,
                              foregroundColor: Colors.black,
                              shape: RoundedRectangleBorder(
                                borderRadius: BorderRadius.circular(20),
                              ),
                            ),
                            child: const Text('Pesan Sekarang'),
                          ),
                        ],
                      ),
                    ),
                    Image.asset(
                      'assets/images/banner.png',
                      height: 80,
                      errorBuilder: (ctx, err, stack) => const Icon(
                        Icons.car_repair,
                        color: Colors.white,
                        size: 60,
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 24),
              const Text(
                "Layanan Kami",
                style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold),
              ),
              const SizedBox(height: 16),
              FutureBuilder<List<JasaModel>>(
                future: _jasaFuture,
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    return const SizedBox(
                      height: 200,
                      child: Center(child: CircularProgressIndicator()),
                    );
                  }

                  if (snapshot.hasError) {
                    return Center(
                      child: Text('Gagal memuat: ${snapshot.error}'),
                    );
                  }

                  if (!snapshot.hasData || snapshot.data!.isEmpty) {
                    return const Center(child: Text("Belum ada layanan"));
                  }

                  return GridView.builder(
                    shrinkWrap: true,
                    physics: const NeverScrollableScrollPhysics(),
                    itemCount: snapshot.data!.length,
                    gridDelegate:
                        const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 2,
                          crossAxisSpacing: 16,
                          mainAxisSpacing: 16,
                          childAspectRatio: 0.8,
                        ),
                    itemBuilder: (context, index) {
                      final jasa = snapshot.data![index];

                      return GestureDetector(
                        onTap: () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(
                              builder: (context) =>
                                  DetailJasaScreen(id: jasa.id),
                            ),
                          );
                        },
                        child: Container(
                          decoration: BoxDecoration(
                            color: const Color(0xFFF5F5F5),
                            borderRadius: BorderRadius.circular(16),
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.stretch,
                            children: [
                              Expanded(
                                child: ClipRRect(
                                  borderRadius: const BorderRadius.vertical(
                                    top: Radius.circular(16),
                                  ),
                                  child:
                                      jasa.fotoUrl != null &&
                                          jasa.fotoUrl!.isNotEmpty
                                      ? Image.network(
                                          jasa.fotoUrl!,
                                          fit: BoxFit.cover,
                                          errorBuilder: (ctx, err, stack) =>
                                              const Icon(
                                                Icons.broken_image,
                                                color: Colors.grey,
                                              ),
                                        )
                                      : const Icon(
                                          Icons.build_circle,
                                          size: 50,
                                          color: Colors.grey,
                                        ),
                                ),
                              ),
                              Padding(
                                padding: const EdgeInsets.all(12.0),
                                child: Column(
                                  children: [
                                    Text(
                                      jasa.nama,
                                      style: const TextStyle(
                                        fontWeight: FontWeight.bold,
                                        fontSize: 14,
                                      ),
                                      textAlign: TextAlign.center,
                                      maxLines: 2,
                                      overflow: TextOverflow.ellipsis,
                                    ),
                                    const SizedBox(height: 4),
                                    Text(
                                      "Rp ${jasa.biaya}",
                                      style: const TextStyle(
                                        fontSize: 12,
                                        color: Colors.grey,
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  );
                },
              ),
            ],
          ),
        ),
      ),
    );
  }
}
