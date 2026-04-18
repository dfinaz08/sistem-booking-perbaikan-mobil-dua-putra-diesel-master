import 'package:flutter/material.dart';
import 'package:frontend/models/kendaraan_model.dart';
import 'package:frontend/services/booking_inspeksi_service.dart';
import 'package:frontend/services/kendaraan_service.dart';
import 'package:intl/intl.dart';

class BuatBookingInspeksiScreen extends StatefulWidget {
  const BuatBookingInspeksiScreen({super.key});

  @override
  State<BuatBookingInspeksiScreen> createState() =>
      _BuatBookingInspeksiScreenState();
}

class _BuatBookingInspeksiScreenState extends State<BuatBookingInspeksiScreen> {
  final GlobalKey<FormState> _formKey = GlobalKey<FormState>();

  final KendaraanService _kendaraanService = KendaraanService();
  final BookingInspeksiService _bookingService = BookingInspeksiService();

  final TextEditingController _dateController = TextEditingController();
  final TextEditingController _keluhanController = TextEditingController();

  late Future<List<KendaraanModel>> _kendaraanFuture;
  late Future<List<int>> _bookedSlotsFuture;

  KendaraanModel? _selectedKendaraan;
  String? _selectedTime;

  bool _isSubmitting = false;

  final List<String> _timeSlots = [
    '08.00',
    '09.00',
    '10.00',
    '11.00',
    '13.00',
    '14.00',
    '15.00',
    '16.00',
  ];

  @override
  void initState() {
    super.initState();
    _kendaraanFuture = _kendaraanService.getSemuaKendaraan();

    final now = DateTime.now();
    _dateController.text = DateFormat('dd/MM/yyyy').format(now);

    _bookedSlotsFuture = _bookingService.getWaktuDibooking(
      DateFormat('yyyy-MM-dd').format(now),
    );
  }

  @override
  void dispose() {
    _dateController.dispose();
    _keluhanController.dispose();
    super.dispose();
  }

  Future<void> _selectDate() async {
    final DateTime? picked = await showDatePicker(
      context: context,
      initialDate: DateTime.now(),
      firstDate: DateTime.now(),
      lastDate: DateTime(2101),
      builder: (context, child) {
        return Theme(
          data: Theme.of(context).copyWith(
            colorScheme: const ColorScheme.light(
              primary: Color(0xFFA11E15),
              onPrimary: Colors.white,
              onSurface: Colors.black,
            ),
          ),
          child: child!,
        );
      },
    );

    if (picked != null) {
      setState(() {
        _dateController.text = DateFormat('dd/MM/yyyy').format(picked);
        _selectedTime = null;

        _bookedSlotsFuture = _bookingService.getWaktuDibooking(
          DateFormat('yyyy-MM-dd').format(picked),
        );
      });
    }
  }

  Future<void> _submitBooking() async {
    if (_formKey.currentState!.validate()) {
      if (_selectedTime == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text("Mohon pilih jam kedatangan"),
            backgroundColor: Colors.red,
          ),
        );
        return;
      }

      setState(() => _isSubmitting = true);

      try {
        final inputDate = DateFormat('dd/MM/yyyy').parse(_dateController.text);
        final datePart = DateFormat('yyyy-MM-dd').format(inputDate);

        final timePart = "${_selectedTime!.replaceAll('.', ':')}:00";

        final jadwalLengkap = "$datePart $timePart";

        await _bookingService.buatBookingInspeksi(
          kendaraanId: _selectedKendaraan!.id,
          jadwalInspeksi: jadwalLengkap,
          keluhan: _keluhanController.text,
        );

        if (!mounted) return;

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text("Booking berhasil dibuat"),
            backgroundColor: Colors.green,
          ),
        );

        Navigator.pop(context, true);
      } catch (e) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(e.toString().replaceAll('Exception: ', '')),
            backgroundColor: Colors.red,
          ),
        );
      } finally {
        if (mounted) setState(() => _isSubmitting = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    const primaryColor = Color(0xFFA11E15);
    const greenColor = Color(0xFF2E7D32);

    final inputDecoration = InputDecoration(
      filled: true,
      fillColor: Colors.grey[50],
      contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: BorderSide(color: Colors.grey.shade300),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: BorderSide(color: Colors.grey.shade300),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: const BorderSide(color: primaryColor, width: 2),
      ),
      errorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: const BorderSide(color: Colors.red, width: 1),
      ),
      focusedErrorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(12),
        borderSide: const BorderSide(color: Colors.red, width: 2),
      ),
    );

    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        title: const Text(
          'Buat Booking Inspeksi',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black),
      ),
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24.0),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const Text(
                "Kendaraan",
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
              const SizedBox(height: 8),
              FutureBuilder<List<KendaraanModel>>(
                future: _kendaraanFuture,
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    return const LinearProgressIndicator(color: primaryColor);
                  }

                  if (!snapshot.hasData || snapshot.data!.isEmpty) {
                    return Container(
                      padding: const EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.orange.shade50,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: const Row(
                        children: [
                          Icon(Icons.warning, color: Colors.orange),
                          SizedBox(width: 8),
                          Expanded(
                            child: Text("Belum ada kendaraan. Tambah dulu!"),
                          ),
                        ],
                      ),
                    );
                  }

                  return DropdownButtonFormField<KendaraanModel>(
                    initialValue: _selectedKendaraan,
                    decoration: inputDecoration.copyWith(
                      hintText: "Pilih kendaraan Anda",
                    ),
                    isExpanded: true,
                    icon: const Icon(Icons.keyboard_arrow_down),
                    validator: (value) =>
                        value == null ? "Mohon pilih kendaraan" : null,
                    items: snapshot.data!.map((kendaraan) {
                      return DropdownMenuItem(
                        value: kendaraan,
                        child: Text(
                          "${kendaraan.nomorPlat} - ${kendaraan.merek}",
                          overflow: TextOverflow.ellipsis,
                        ),
                      );
                    }).toList(),
                    onChanged: (val) {
                      setState(() {
                        _selectedKendaraan = val;
                      });
                    },
                  );
                },
              ),

              const SizedBox(height: 24),

              const Text(
                "Tanggal Inspeksi",
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _dateController,
                readOnly: true,
                onTap: _selectDate,
                validator: (value) =>
                    value!.isEmpty ? "Mohon pilih tanggal inspeksi" : null,
                decoration: inputDecoration.copyWith(
                  hintText: "Pilih tanggal",
                  suffixIcon: const Icon(
                    Icons.calendar_today,
                    color: primaryColor,
                  ),
                ),
              ),

              const SizedBox(height: 24),

              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  const Text(
                    "Jam Kedatangan",
                    style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
                  ),
                  if (_selectedTime != null)
                    Text(
                      _selectedTime!,
                      style: const TextStyle(
                        fontWeight: FontWeight.bold,
                        color: greenColor,
                      ),
                    ),
                ],
              ),
              const SizedBox(height: 12),

              FutureBuilder<List<int>>(
                future: _bookedSlotsFuture,
                builder: (context, snapshot) {
                  if (snapshot.connectionState == ConnectionState.waiting) {
                    return const Center(
                      child: Padding(
                        padding: EdgeInsets.all(20.0),
                        child: CircularProgressIndicator(color: primaryColor),
                      ),
                    );
                  }

                  List<int> bookedHoursInt = snapshot.data ?? [];

                  List<String> bookedSlots = bookedHoursInt
                      .map((h) => '${h.toString().padLeft(2, '0')}.00')
                      .toList();

                  return GridView.builder(
                    shrinkWrap: true,
                    physics: const NeverScrollableScrollPhysics(),
                    gridDelegate:
                        const SliverGridDelegateWithFixedCrossAxisCount(
                          crossAxisCount: 4,
                          childAspectRatio: 2.2,
                          crossAxisSpacing: 10,
                          mainAxisSpacing: 10,
                        ),
                    itemCount: _timeSlots.length,
                    itemBuilder: (context, index) {
                      final time = _timeSlots[index];
                      final isBooked = bookedSlots.contains(time);
                      final isSelected = _selectedTime == time;

                      Color bgColor = Colors.white;
                      Color borderColor = Colors.grey.shade300;
                      Color textColor = Colors.black87;

                      if (isBooked) {
                        bgColor = Colors.red.shade50;
                        borderColor = Colors.red.shade200;
                        textColor = Colors.red.shade300;
                      } else if (isSelected) {
                        bgColor = greenColor;
                        borderColor = greenColor;
                        textColor = Colors.white;
                      }

                      return GestureDetector(
                        onTap: isBooked
                            ? () => ScaffoldMessenger.of(context).showSnackBar(
                                const SnackBar(
                                  content: Text("Jam ini sudah penuh"),
                                  backgroundColor: Colors.red,
                                  duration: Duration(milliseconds: 1000),
                                ),
                              )
                            : () {
                                setState(() {
                                  _selectedTime = time;
                                });
                              },
                        child: Container(
                          alignment: Alignment.center,
                          decoration: BoxDecoration(
                            color: bgColor,
                            borderRadius: BorderRadius.circular(8),
                            border: Border.all(color: borderColor),
                          ),
                          child: Text(
                            time,
                            style: TextStyle(
                              color: textColor,
                              fontWeight: FontWeight.bold,
                              decoration: isBooked
                                  ? TextDecoration.lineThrough
                                  : null,
                            ),
                          ),
                        ),
                      );
                    },
                  );
                },
              ),

              const SizedBox(height: 12),
              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  _buildLegend(Colors.white, Colors.grey, "Tersedia"),
                  const SizedBox(width: 16),
                  _buildLegend(greenColor, greenColor, "Dipilih"),
                  const SizedBox(width: 16),
                  _buildLegend(
                    Colors.red.shade50,
                    Colors.red.shade200,
                    "Penuh",
                  ),
                ],
              ),

              const SizedBox(height: 24),

              const Text(
                "Keluhan Utama",
                style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
              ),
              const SizedBox(height: 8),
              TextFormField(
                controller: _keluhanController,
                maxLines: 4,
                validator: (value) => value!.trim().isEmpty
                    ? "Mohon isi keluhan kendaraan"
                    : null,
                decoration: inputDecoration.copyWith(
                  hintText: "Contoh: Rem bunyi berdecit...",
                ),
              ),

              const SizedBox(height: 20),

              Container(
                alignment: Alignment.center,
                padding: EdgeInsets.all(16),
                decoration: BoxDecoration(
                  borderRadius: BorderRadius.circular(12),
                  color: Colors.red.shade50,
                  border: Border.all(color: Colors.red.shade200),
                ),
                child: Text(
                  "Inspeksi dikenakan biaya Rp 200.000",
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.bold,
                    color: Colors.red.shade300,
                  ),
                ),
              ),

              const SizedBox(height: 20),

              SizedBox(
                width: double.infinity,
                height: 50,
                child: ElevatedButton(
                  onPressed: _isSubmitting ? null : _submitBooking,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: primaryColor,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: _isSubmitting
                      ? const SizedBox(
                          height: 20,
                          width: 20,
                          child: CircularProgressIndicator(
                            color: Colors.white,
                            strokeWidth: 2,
                          ),
                        )
                      : const Text(
                          "Buat Booking",
                          style: TextStyle(
                            color: Colors.white,
                            fontWeight: FontWeight.bold,
                            fontSize: 16,
                          ),
                        ),
                ),
              ),
              const SizedBox(height: 20),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildLegend(Color color, Color borderColor, String label) {
    return Row(
      children: [
        Container(
          width: 12,
          height: 12,
          decoration: BoxDecoration(
            color: color,
            border: Border.all(color: borderColor),
            borderRadius: BorderRadius.circular(4),
          ),
        ),
        const SizedBox(width: 6),
        Text(label, style: const TextStyle(fontSize: 12, color: Colors.grey)),
      ],
    );
  }
}
