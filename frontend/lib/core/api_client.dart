import 'dart:convert';
import 'dart:io';

import 'package:frontend/core/session_manager.dart';
import 'package:http/http.dart' as http;

class ApiClient {
  Future<Map<String, String>> _getHeaders() async {
    final String? token = await SessionManager.getToken();
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  Future<Map<String, String>> _getMultipartHeaders() async {
    final String? token = await SessionManager.getToken();
    return {
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }

  Future<http.Response> get(String url) async {
    final headers = await _getHeaders();
    return await http.get(Uri.parse(url), headers: headers);
  }

  Future<http.Response> post(String url, {Map<String, dynamic>? body}) async {
    final headers = await _getHeaders();
    return await http.post(
      Uri.parse(url),
      headers: headers,
      body: jsonEncode(body),
    );
  }

  Future<http.Response> postMultipart(
    String url, {
    Map<String, String>? fields,
    Map<String, File>? files,
    String method = 'POST',
  }) async {
    final uri = Uri.parse(url);
    final request = http.MultipartRequest(method, uri);

    final headers = await _getMultipartHeaders();
    request.headers.addAll(headers);

    if (fields != null) {
      request.fields.addAll(fields);
    }

    if (files != null) {
      for (var entry in files.entries) {
        final fieldName = entry.key;
        final file = entry.value;

        if (await file.exists()) {
          request.files.add(
            await http.MultipartFile.fromPath(fieldName, file.path),
          );
        }
      }
    }

    final streamedResponse = await request.send();
    return await http.Response.fromStream(streamedResponse);
  }
}
