import 'package:flutter/material.dart';
import 'package:swifty_proteins/view/sign_up.dart';

import '../username_field.dart';
import '../password_field.dart';


Widget buildBiometricLogin({
  required BuildContext context,
  required TextEditingController usernameController,
  required TextEditingController passwordController,
  required bool isLoading,
  required bool obscureText,
  required VoidCallback toggleObscureText,
  required VoidCallback authenticateWithBiometrics,
}) {
  return Column(
    mainAxisAlignment: MainAxisAlignment.center,
    children: [
      buildUsernameField(
        usernameController: usernameController,
        labelText: 'enter a username',
      ),
      const SizedBox(height: 16.0),
      buildPasswordField(
        passwordController: passwordController,
        labelText: 'enter a password',
        obscureText: obscureText,
        toggleObscureText: toggleObscureText,
      ),
        const SizedBox(height: 16.0),
        isLoading
            ?  CircularProgressIndicator(
                color: Colors.blue.shade700,
            )
            : InkWell(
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
          const SizedBox(height: 16.0),
          TextButton(
            onPressed: () {
              // Navigate to the sign-up page
              Navigator.push(context, MaterialPageRoute(builder: (context) => const SignUpPage()));
            },
            child: const Text('Create Account'),
          ),

    ],
  );
}