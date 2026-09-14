import 'package:dio/dio.dart';
import '../models/user.dart';

class UserService {
  final Dio dio;

  UserService(String token)
  : dio = Dio(
          BaseOptions(
            baseUrl: 'https://api.intra.42.fr/v2/',
            headers: {
              'Authorization': 'Bearer $token',
            },
          ),
        );

        Future<User> getUser(String login) async {
          try {
            final response = await dio.get('users/$login');
            return User.fromJson(response.data);
          } catch (e) {
            throw Exception('Failed to load user: $e');
          }
        }
}
