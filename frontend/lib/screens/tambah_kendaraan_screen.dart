import 'dart:io';

import 'package:flutter/material.dart';
import 'package:frontend/services/kendaraan_service.dart';
import 'package:image_picker/image_picker.dart';

class TambahKendaraanScreen extends StatefulWidget {
  const TambahKendaraanScreen({super.key});

  @override
  State<TambahKendaraanScreen> createState() => TambahKendaraanScreenState();
}

class TambahKendaraanScreenState extends State<TambahKendaraanScreen> {
  final GlobalKey<FormState> _formKey = GlobalKey<FormState>();
  final KendaraanService _kendaraanService = KendaraanService();

  final TextEditingController _platController = TextEditingController();
  final TextEditingController _rangkaController = TextEditingController();
  final TextEditingController _mesinController = TextEditingController();
  final TextEditingController _merekController = TextEditingController();
  final TextEditingController _modelController = TextEditingController();
  final TextEditingController _tahunController = TextEditingController();

  File? _selectedImage;
  bool _isLoading = false;

  final Color _primaryColor = const Color(0xFFA11E15);

  @override
  void dispose() {
    _platController.dispose();
    _rangkaController.dispose();
    _mesinController.dispose();
    _merekController.dispose();
    _modelController.dispose();
    _tahunController.dispose();
    super.dispose();
  }

  Future<void> _pickImage() async {
    final ImagePicker picker = ImagePicker();
    final XFile? image = await picker.pickImage(
      source: ImageSource.gallery,
      imageQuality: 50,
    );

    if (image != null) {
      setState(() {
        _selectedImage = File(image.path);
      });
    }
  }

  Future<void> _submitForm() async {
    if (_formKey.currentState!.validate()) {
      if (_selectedImage == null) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text("Mohon pilih foto kendaraan"),
            backgroundColor: Colors.red,
          ),
        );
        return;
      }

      setState(() => _isLoading = true);

      try {
        await _kendaraanService.tambahKendaraan(
          nomorPlat: _platController.text,
          nomorRangka: _rangkaController.text,
          nomorMesin: _mesinController.text,
          merek: _merekController.text,
          model: _modelController.text,
          tahun: _tahunController.text,
          file: _selectedImage!,
        );

        if (!mounted) return;

        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text("Berhasil menambah kendaraan"),
            backgroundColor: Colors.green,
          ),
        );

        Navigator.pop(context, true);
      } catch (e) {
        if (!mounted) return;
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text("Gagal: ${e.toString()}"),
            backgroundColor: Colors.red,
          ),
        );
      } finally {
        if (mounted) setState(() => _isLoading = false);
      }
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: const Text(
          'Tambah Kendaraan',
          style: TextStyle(color: Colors.black, fontWeight: FontWeight.bold),
        ),
        centerTitle: true,
        backgroundColor: Colors.white,
        elevation: 0,
        iconTheme: const IconThemeData(color: Colors.black),
      ),
      backgroundColor: Colors.white,
      body: SingleChildScrollView(
        padding: const EdgeInsets.all(24.0),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              GestureDetector(
                onTap: _pickImage,
                child: Container(
                  height: 200,
                  decoration: BoxDecoration(
                    color: Colors.grey[200],
                    borderRadius: BorderRadius.circular(12),
                    border: Border.all(color: Colors.grey[300]!),
                    image: _selectedImage != null
                        ? DecorationImage(
                            image: FileImage(_selectedImage!),
                            fit: BoxFit.cover,
                          )
                        : null,
                  ),
                  child: _selectedImage == null
                      ? Column(
                          mainAxisAlignment: MainAxisAlignment.center,
                          children: [
                            Icon(
                              Icons.camera_alt,
                              size: 50,
                              color: Colors.grey[400],
                            ),
                            const SizedBox(height: 8),
                            Text(
                              "Ketuk untuk upload foto",
                              style: TextStyle(color: Colors.grey[600]),
                            ),
                          ],
                        )
                      : null,
                ),
              ),
              const SizedBox(height: 24),

              _buildTextField(
                controller: _platController,
                label: "Nomor Plat",
                icon: Icons.tag,
                validator: (value) =>
                    value!.isEmpty ? "Nomor Plat wajib diisi" : null,
              ),
              const SizedBox(height: 16),
              _buildTextField(
                controller: _merekController,
                label: "Merek (contoh: Toyota, Honda)",
                icon: Icons.branding_watermark,
                validator: (value) =>
                    value!.isEmpty ? "Merek wajib diisi" : null,
              ),
              const SizedBox(height: 16),
              Row(
                children: [
                  Expanded(
                    child: _buildTextField(
                      controller: _modelController,
                      label: "Model",
                      icon: Icons.directions_car,
                      validator: (value) =>
                          value!.isEmpty ? "Model kendaraan wajib diisi" : null,
                    ),
                  ),
                  const SizedBox(width: 16),
                  Expanded(
                    child: _buildTextField(
                      controller: _tahunController,
                      label: "Tahun",
                      icon: Icons.calendar_today,
                      keyboardType: TextInputType.number,
                      validator: (value) =>
                          value!.isEmpty ? "Tahun kendaraan wajib diisi" : null,
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 16),
              _buildTextField(
                controller: _rangkaController,
                label: "Nomor Rangka",
                icon: Icons.format_list_numbered,
                validator: (value) =>
                    value!.isEmpty ? "Nomor Rangka wajib diisi" : null,
              ),
              const SizedBox(height: 16),
              _buildTextField(
                controller: _mesinController,
                label: "Nomor Mesin",
                icon: Icons.settings,
                validator: (value) =>
                    value!.isEmpty ? "Nomor Mesin wajib diisi" : null,
              ),

              const SizedBox(height: 32),

              SizedBox(
                height: 50,
                child: ElevatedButton(
                  onPressed: _isLoading ? null : _submitForm,
                  style: ElevatedButton.styleFrom(
                    backgroundColor: _primaryColor,
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(8),
                    ),
                  ),
                  child: _isLoading
                      ? const SizedBox(
                          height: 20,
                          width: 20,
                          child: CircularProgressIndicator(
                            color: Colors.white,
                            strokeWidth: 2,
                          ),
                        )
                      : const Text(
                          "Simpan Kendaraan",
                          style: TextStyle(
                            fontSize: 16,
                            fontWeight: FontWeight.bold,
                            color: Colors.white,
                          ),
                        ),
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    String? Function(String?)? validator,
    TextInputType keyboardType = TextInputType.text,
  }) {
    return TextFormField(
      controller: controller,
      validator: validator,
      keyboardType: keyboardType,
      decoration: InputDecoration(
        labelText: label,
        prefixIcon: Icon(icon, color: Colors.grey[600], size: 20),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(8),
          borderSide: BorderSide(color: Colors.grey[300]!),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(8),
          borderSide: BorderSide(color: Colors.grey[300]!),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(8),
          borderSide: BorderSide(color: _primaryColor),
        ),
        filled: true,
        fillColor: Colors.grey[50],
      ),
    );
  }
}
