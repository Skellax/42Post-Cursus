import 'dart:convert';
import 'package:dio/dio.dart';
import 'package:flutter/foundation.dart';
import 'package:flutter/services.dart';
import '../models/user.dart';

class LocalService {
  final Dio _dio;

  LocalService({Dio? dio}) : _dio = dio ?? Dio();

  Future<User?> fetchUser(String login, {String? token}) async {
    final normalizedLogin = login.trim();
    if (normalizedLogin.isEmpty) {
      return null;
    }

    if (token != null && token.isNotEmpty) {
      try {
        final response = await _dio.get(
          'https://api.intra.42.fr/v2/users/$normalizedLogin',
          options: Options(
            headers: {
              'Authorization': 'Bearer $token',
              'Accept': 'application/json',
            },
          ),
        );

        if (response.statusCode == 200 && response.data is Map) {
          return User.fromApiJson(Map<String, dynamic>.from(response.data));
        }
      } on DioException catch (e) {
        debugPrint('Failed to fetch user from 42 API: ${e.message}');
      }
    }

    if (normalizedLogin == 'mfuhrman') {
      final data = await rootBundle.loadString('assets/mock_user.json');
      final jsonData = json.decode(data);
      return User.fromJson(jsonData);
    }

    return null;
  }
}