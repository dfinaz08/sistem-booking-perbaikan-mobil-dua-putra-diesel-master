import 'package:frontend/models/jadwal_perbaikan_model.dart';

class PembayaranModel {
  final int id;
  final int jadwalPerbaikanId;
  final String orderId;
  final String? transactionId;
  final String? paymentType;
  final String? vaNumber;
  final double grossAmount;
  final String tipe;
  final String status;
  final JadwalPerbaikanModel jadwalPerbaikanModel;

  const PembayaranModel({
    required this.id,
    required this.jadwalPerbaikanId,
    required this.orderId,
    required this.transactionId,
    required this.paymentType,
    required this.vaNumber,
    required this.grossAmount,
    required this.tipe,
    required this.status,
    required this.jadwalPerbaikanModel,
  });

  factory PembayaranModel.make(Map<String, dynamic> data) {
    return PembayaranModel(
      id: data['id'],
      jadwalPerbaikanId: data['jadwal_perbaikan_id'],
      orderId: data['order_id'],
      transactionId: data['transaction_id'],
      paymentType: data['payment_type'],
      vaNumber: data['va_number'],
      grossAmount: data['gross_amount'],
      tipe: data['tipe'],
      status: data['status'],
      jadwalPerbaikanModel: JadwalPerbaikanModel.make(data['jadwal_perbaikan']),
    );
  }
}
