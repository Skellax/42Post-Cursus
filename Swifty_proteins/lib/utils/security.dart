import 'package:crypto/crypto.dart';
import 'dart:convert';

import '../Exception/front_exception.dart';


/// Encrypts the password using SHA-256 hashing algorithm.
String encryptPassword(String password)  {
  final bytes = utf8.encode(password);
  final digest = sha256.convert(bytes);
  return digest.toString();
}

/// Validates the password based on security requirements.
bool checkSecurityPassword(String password) {
  if (password.length < 6) {
    throw FrontException('Password must be at least 6 characters long.', code: 400);
  } else if (!RegExp(r'[A-Z]').hasMatch(password)) {
    throw FrontException('Password must contain at least one uppercase letter.', code: 400);
  } else if (!RegExp(r'[a-z]').hasMatch(password)) {
    throw FrontException('Password must contain at least one lowercase letter.', code: 400);
  } else if (!RegExp(r'[0-9]').hasMatch(password)) {
    throw FrontException('Password must contain at least one number.', code: 400);
  } else if (!RegExp(r'[!@#$%^&*(),.?":{}|<>]').hasMatch(password)) {
    throw FrontException('Password must contain at least one special character.', code: 400);
  }
  return true;
}

/// Validates the username based on security requirements.
bool checkSecurityUsername(String username, ) {
  if (username.length < 3) {
    throw FrontException('Username must be at least 3 characters long.', code: 400);
  } 
  return true;
}