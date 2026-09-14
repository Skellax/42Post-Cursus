import 'package:flutter/material.dart';


Widget buildPasswordField({
  required TextEditingController passwordController,
  required String labelText,
  required bool obscureText,
  required VoidCallback toggleObscureText,
}) {
  return Row(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              SizedBox(
                width: 300,
                  child: TextFormField(
                  controller: passwordController,
                  decoration:  InputDecoration(
                    labelText: labelText,
                    border: OutlineInputBorder(),
                    enabledBorder: OutlineInputBorder(
                      borderSide: BorderSide(color: Colors.blue.shade200, width: 1.0),
                      borderRadius: BorderRadius.circular(8.0),
                    ),
                    errorBorder: OutlineInputBorder(
                      borderSide: BorderSide(color: Colors.red.shade200, width: 1.5),
                    ),
                    suffixIcon: IconButton(
                      icon: Icon(
                        obscureText ? Icons.visibility : Icons.visibility_off,
                      ),
                      onPressed: () {
                        toggleObscureText();
                      },
                    ),
                  ),
                  obscureText: obscureText,
                  validator: (value) {
                    if (value == null || value.isEmpty) {
                      return 'Please enter a password.';
                    }
                    return null;
                  },
                ),
              ),   
            ],
          );
}
