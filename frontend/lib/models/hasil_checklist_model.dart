import 'package:frontend/models/checklist_item_model.dart';

class HasilChecklistModel {
  final int id;
  final int hasilInspeksiId;
  final int checklistItemId;
  final String status;
  final String? catatan;
  final ChecklistItemModel checklistItemModel;

  const HasilChecklistModel({
    required this.id,
    required this.hasilInspeksiId,
    required this.checklistItemId,
    required this.status,
    this.catatan,
    required this.checklistItemModel,
  });

  factory HasilChecklistModel.make(Map<String, dynamic> data) {
    return HasilChecklistModel(
      id: data['id'],
      hasilInspeksiId: data['hasil_inspeksi_id'],
      checklistItemId: data['checklist_item_id'],
      status: data['status'],
      catatan: data['catatan'],
      checklistItemModel: ChecklistItemModel.make(data['checklist_item']),
    );
  }
}
