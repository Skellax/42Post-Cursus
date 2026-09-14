import 'package:flutter/material.dart';

import '../password_field.dart';

Widget buildReLogin({
  required BuildContext context,
  required TextEditingController passwordController,
  required String username,
  required bool isLoading,
  required bool obscureText,
  required VoidCallback toggleObscureText,
  required VoidCallback authenticateWithPassword,
  required VoidCallback authenticateWithBiometrics,
}) {
  return Column(
    mainAxisAlignment: MainAxisAlignment.center,
    children: [
      Text(
        'Welcome back, $username!',
        style: TextStyle(
          fontSize: 20.0,
          fontWeight: FontWeight.bold,
          color: Colors.blue.shade700,
        ),
      ),
      const SizedBox(height: 16.0),
      buildPasswordField(
        passwordController: passwordController,
        labelText: 'enter your password',
        obscureText: obscureText,
        toggleObscureText: toggleObscureText,
      ),
      const SizedBox(height: 16.0),
      isLoading
          ? CircularProgressIndicator(
              color: Colors.blue.shade700,
            )
          : Column(
              children: [
                InkWell(
                  onTap: authenticateWithBiometrics,
                  child: Padding(
                    padding: const EdgeInsets.all(8.0),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      mainAxisAlignment: MainAxisAlignment.center,
                      children: [
                        Icon(
                          Icons.fingerprint,
                          size: 48.0,
                          color: Colors.blue.shade700,
                        ),
                        const SizedBox(width: 8.0),
                        Text(
                          'Login with Biometrics',
                          style: TextStyle(
                            fontSize: 16.0,
                            color: Colors.blue.shade700,
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
                const SizedBox(height: 8.0),
                Text(
                  'or',
                  style: TextStyle(
                    fontSize: 16.0,
                    color: Colors.grey.shade600,
                  ),
                ),
                const SizedBox(height: 8.0),
                ElevatedButton(
                  onPressed: authenticateWithPassword,
                  child: const Text('Login with Password'),
                ),
              ],
            ),
    ],
  );
}
