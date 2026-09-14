import 'package:flutter/material.dart';

class AppSnackBar {

  /// Displays a SnackBar with a success message.
  static void showSuccess(BuildContext context, String message) {
    if (!context.mounted) return;

    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message, style: 
         TextStyle(
          color: Colors.green.shade700,
          fontWeight: FontWeight.bold,
        )),
        backgroundColor: Colors.green.shade200,
        duration: const Duration(seconds: 3),
      ),
    );
  }

  /// Displays a SnackBar with an error message.
  static void showError(BuildContext context, String message) {
    if (!context.mounted) return; // Check if the context is still valid
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message, style:
         TextStyle(
          color: Colors.red.shade700,
          fontWeight: FontWeight.bold,
        )),
        backgroundColor: Colors.red.shade200,
        duration: const Duration(seconds: 3),
      ),
    );
  }
}
