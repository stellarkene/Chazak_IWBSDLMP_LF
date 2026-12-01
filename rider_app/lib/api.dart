import 'dart:typed_data';
import 'package:dio/dio.dart';

// Emulator: 10.0.2.2 | USB phone + adb reverse: 127.0.0.1
const baseUrl = 'http://10.0.2.2:8000/api';

final dio = Dio(BaseOptions(
  baseUrl: baseUrl,
  headers: {'Accept': 'application/json'},
  connectTimeout: const Duration(seconds: 10),
));

Future<void> login(String email, String password) async {
  final res = await dio.post('/login', data: {'email': email, 'password': password});
  dio.options.headers['Authorization'] = 'Bearer ${res.data['token']}';
}

Future<int> scanOrder(Map<String, dynamic> payload) async {
  final res = await dio.post('/rider/scan', data: {
    ...payload,
    'scanned_at': DateTime.now().toUtc().toIso8601String(),
  });
  return res.data['delivery_id'] as int;
}

Future<void> uploadSignature(int deliveryId, Uint8List bytes) async {
  final form = FormData.fromMap({
    'signature': MultipartFile.fromBytes(bytes, filename: 'sig.png'),
  });
  await dio.post('/rider/deliveries/$deliveryId/signature', data: form);
}

String errorMessage(Object e) {
  if (e is DioException) {
    final d = e.response?.data;
    if (d is Map && d['message'] != null) return d['message'].toString();
    return e.message ?? 'Network error';
  }
  return e.toString();
}