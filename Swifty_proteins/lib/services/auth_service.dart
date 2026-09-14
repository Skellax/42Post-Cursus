import 'package:flutter_keystore/flutter_keystore.dart';
import '../utils/security.dart';
import '../Exception/front_exception.dart';
import 'log_service.dart';



class AuthService {
  final FlutterKeystore _flutterKeystore = FlutterKeystore();




  /// Stores the username and password in the keystore after validating them.
  /// Throws an exception if the username or password does not meet security requirements or if there is an error accessing the keystore.
  Future<void> storeCredentials(String username, String password) async {
    try {
      checkSecurityUsername(username);
      checkSecurityPassword(password);
      await _flutterKeystore.write('username', username);
      await _flutterKeystore.write('password', encryptPassword(password));
    } on FrontException catch (e) {
      throw FrontException(e.message, code: e.code);
    } catch (e, stackTrace) {
      LogService.error('Error storing credentials: ${e.toString()}', e, stackTrace);
      throw Exception(e.toString());

    }
  }

  /// Checks if the provided username and password match the stored credentials.
  /// Throws an exception if the credentials do not match or if there is an error accessing the keystore.
  Future<bool> checkCredentials(String username, String password) async {
    try {
      final storedUsername = await _flutterKeystore.read('username');
      if (storedUsername == null) {
        throw FrontException('No stored username found.', code: 404);
      } else if (storedUsername != username) {
        throw FrontException('Username does not match.', code: 401);
      }
      final storedPassword = await _flutterKeystore.read('password');
      if (storedPassword == null) {
        throw FrontException('No stored password found.', code: 404);
      } else if (storedPassword != encryptPassword(password)) {
        throw FrontException('Password does not match.', code: 401);
      }
      return true;
    } on FrontException catch (e) {
      throw FrontException(e.message, code: e.code);
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  /// Checks if the provided password matches the stored password.
  /// Throws an exception if the password does not match or if there is an error accessing the keystore.
  Future<bool> checkCredentialsPassword(String password) async {
    try {
      final storedPassword = await _flutterKeystore.read('password');
      if (storedPassword == null) {
        throw FrontException('No stored password found.', code: 404);
      } else if (storedPassword != encryptPassword(password)) {
        throw FrontException('Password does not match.', code: 401);
      }
      return true;
    } on FrontException catch (e) {
      throw FrontException(e.message, code: e.code);
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  /// Checks if the provided username exists in the keystore.
  /// Throws an exception if the username exists or if there is an error accessing the keystore
  Future<bool> checkCredentialsUsername(String username) async {
    try {
      final storedUsername = await _flutterKeystore.read('username');
      if (storedUsername == username) {
        throw FrontException('Username does exist.', code: 409);
      }
      return true;
    } catch (e) {
      throw Exception(e.toString());
    }
  }

  /// Clears the stored username and password from the keystore.
  Future <void> clearCredentials() async {
    await _flutterKeystore.delete('username');
    await _flutterKeystore.delete('password');  
  }

  /// Checks if there are stored credentials in the keystore.
  /// Returns true if both username and password are stored, false otherwise.
  Future <bool> hasStoredCredentials() async {
    final storedUsername = await _flutterKeystore.read('username');
    final storedPassword = await _flutterKeystore.read('password');
    return storedUsername != null && storedPassword != null;
  }

  /// Retrieves the stored username from the keystore.
  /// Returns the stored username if it exists, null otherwise.
  Future <String?> getStoredUsername() async {
    return await _flutterKeystore.read('username');
  }
}