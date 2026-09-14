import 'package:flutter/material.dart';
import 'package:swifty_proteins/Exception/front_exception.dart';
import '../services/log_service.dart';
import '../services/auth_service.dart';
import '../helpers/app_snack_bar.dart';

import '../widgets/username_field.dart';
import '../widgets/password_field.dart';

class SignUpPage extends StatefulWidget {
  const SignUpPage({super.key});

  @override
  State<SignUpPage> createState() => _SignUpPageState();
}

class _SignUpPageState extends State<SignUpPage> {
  final _formKey = GlobalKey<FormState>();
  final AuthService _authService = AuthService();
  final TextEditingController _usernameController = TextEditingController();
  final TextEditingController _passwordController = TextEditingController();

  bool _obscureText = true;





  /// Signs up the user by storing their credentials using the AuthService.
  /// Displays a success message if the credentials are stored successfully, or an error message if there is an exception.
  Future<void> _signUp(String username, String password) async {
    try {
       // Check if the context is still valid
      await _authService.checkCredentialsUsername(username);
      await _authService.storeCredentials(username, password);
      if (!mounted) return;
      Navigator.popAndPushNamed(context, '/login');
      AppSnackBar.showSuccess(context, 'Sign up successful!');
    } on FrontException catch (e) {
      AppSnackBar.showError(context, e.toString());
    } catch (e, stackTrace) {
      LogService.error(e.toString(), e, stackTrace);
    }
  }


  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar : AppBar(
        title: const Text('Sign Up Page'),
      ),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Form(
          key: _formKey,
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              buildUsernameField(
                usernameController: _usernameController,
                labelText: 'enter a username',
              ),
              const SizedBox(height: 16.0),
              buildPasswordField(
                passwordController: _passwordController,
                labelText: 'enter a password',
                obscureText: _obscureText,
                toggleObscureText: () {
                  setState(() {
                    _obscureText = !_obscureText;
                  });
                },
              ),
              ElevatedButton(
                onPressed: () {
                  if (_formKey.currentState!.validate()) {
                    _signUp(_usernameController.text, _passwordController.text);
                  }
                },
                child: const Text('Sign Up'),
              ),
             
            ],
          ),
        ),
      ),
    );
  }
}