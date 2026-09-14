import 'package:flutter/material.dart';
import 'package:swifty_proteins/theme/app_theme.dart';
import '../services/auth_service.dart';
import '../services/biometric.dart';
import '../services/log_service.dart';
import '../helpers/app_snack_bar.dart';

import '../widgets/login/classic_login.dart';
import '../widgets/login/biometric_login.dart';
import '../widgets/login/re_login.dart';

import '../Exception/front_exception.dart';





class LoginPage extends StatefulWidget {
  const LoginPage({super.key});

  @override
  State<LoginPage> createState() => _LoginPageState();
}



class _LoginPageState extends State<LoginPage> with WidgetsBindingObserver {

  final _formKey = GlobalKey<FormState>();
  //controllers for the username and password text fields
  final TextEditingController _usernameController = TextEditingController();
  final TextEditingController _passwordController = TextEditingController();

  final AuthService _authService = AuthService();
  final BiometricService _localAuth = BiometricService();

  bool _obscureText = true;
  bool _biometricAvailable = false;
  bool _isAuthenticated = false;
  bool _isLoading = false;
  bool _isInit = false; 

  late String _username;

  



  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addObserver(this);
    _initialize();
  }

    @override
  void dispose() {
    WidgetsBinding.instance.removeObserver(this);
    super.dispose();
  }


  @override
  void didChangeAppLifecycleState(AppLifecycleState state) {
    if (state == AppLifecycleState.resumed) {
      Navigator.of(context).pushReplacementNamed('/');
    }
  }

  Future<void> _initialize() async {
    try {
      await _checkBiometricAvailability();
      await _initializeLoginMode();
      await _loadStoredUsername();
    } catch (e, stackTrace) {
      LogService.error('Error during initialization', e, stackTrace);
    } finally {
      if (mounted) {
        setState(() {
          _isInit = true;
        });
      }
    }
  }
  
  Future <void> _loadStoredUsername() async {
    try {
      final storedUsername = await _authService.getStoredUsername();
      if (storedUsername != null) {
        setState(() {
          _username = storedUsername;
        });
      }
    } catch (e, stackTrace) {
      LogService.error('Error loading stored username', e, stackTrace);
    }
  }


  void _toggleObscureText() {
    setState(() {
      _obscureText = !_obscureText;
    });
  }

  Future<void> _initializeLoginMode() async {
    _isAuthenticated = await _authService.hasStoredCredentials();
  }

  Future<void> _checkBiometricAvailability() async {
    try {
      bool available = await _localAuth.isBiometricAvailable();
      LogService.debug('Biometric availability: $available');
      setState(() {
        _biometricAvailable = available;
      });
    } on FrontException catch (e, stackTrace) {
      LogService.error('FrontException during biometric availability check', e, stackTrace);
      if (!mounted) return;
      AppSnackBar.showError(context, e.message);   
    } on Exception catch (e, stackTrace) {
      // Handle any errors that might occur during the check
      LogService.error('Error checking biometric availability: $e', stackTrace);
    }
  }


  Future <void> _authenticateWithBiometrics() async {
    setState(() {
      _isLoading = true;
    });
    await Future.delayed(const Duration(milliseconds: 500)); // Simulate a short delay for better UX
    try {
      final bool authenticated = await _localAuth.authenticate();
      final bool checkedCredentials = !_isAuthenticated ? 
      await _authService.checkCredentials(_usernameController.text, _passwordController.text) : 
      true;
      if (!mounted) return;
      if (!checkedCredentials) {
        AppSnackBar.showError(context, 'Invalid username or password.');
        return;
      }
      if (authenticated) {
        _isAuthenticated ? AppSnackBar.showSuccess(context, 'Re-login successful!') :
        AppSnackBar.showSuccess(context, 'Biometric authentication successful!');
        setState(() {
          _isAuthenticated = true;       
        });
        _usernameController.text = await _authService.getStoredUsername() ?? '';
        if (!mounted) return;   
        Navigator.pushReplacementNamed(context, '/home');
      } else {
        AppSnackBar.showError(context, 'Biometric authentication failed.');
      }
    } on FrontException catch (e, stackTrace) {
      if (!mounted) return;
      AppSnackBar.showError(context, e.message);
      LogService.error('FrontException during biometric authentication: ${e.message}', e, stackTrace);
    } on Exception catch (e, stackTrace) {
      if (!mounted) return;
      AppSnackBar.showError(context, 'An unexpected error occurred during biometric authentication. Please try again.');
      LogService.error('Error during biometric authentication',  e,  stackTrace);
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }


  Future <void> _authenticate() async {
    if (_formKey.currentState!.validate()) {
      try {
        await Future.delayed(const Duration(milliseconds: 500)); // Simulate a short delay for better UX
        final bool checkedCredentials = _isAuthenticated
            ? await _authService.checkCredentialsPassword(_passwordController.text)
            : await _authService.checkCredentials(_usernameController.text, _passwordController.text);
        if (!mounted) return; // Check if the widget is still mounted before calling setState
        if (checkedCredentials) {
          _isAuthenticated ? AppSnackBar.showSuccess(context, 'Re-login successful!') : 
          AppSnackBar.showSuccess(context, 'Login successful!');
          setState(() {
            _isAuthenticated = true;
          });
          _usernameController.text = await _authService.getStoredUsername() ?? '';
          if (!mounted) return; // Check if the widget is still mounted before navigating
          Navigator.pushReplacementNamed(context, '/home');
        } else {
          AppSnackBar.showError(context, 'Invalid username or password.');
        }
      } on FrontException catch (e, stackTrace) {
        if (!mounted) return;
        AppSnackBar.showError(context, e.message);
        LogService.error('FrontException during authentication: ${e.message}', stackTrace);
      }
       on Exception catch (e, stackTrace) {
        AppSnackBar.showError(context, 'An unexpected error occurred. Please try again.');
        LogService.error('Error during authentication', e, stackTrace);
      }
    }
  }


  Widget buildBodyContent() {

    if (!_isAuthenticated && _biometricAvailable && _isInit) {
      return buildBiometricLogin(
        context: context,
        usernameController: _usernameController,
        passwordController: _passwordController,
        isLoading: _isLoading,
        obscureText: _obscureText,
        toggleObscureText: _toggleObscureText,
        authenticateWithBiometrics: _authenticateWithBiometrics,
      );
    } else if (_isAuthenticated && _isInit) {
      return buildReLogin(
        context: context,
        username: _username,
        passwordController: _passwordController,
        isLoading: _isLoading,
        obscureText: _obscureText,
        toggleObscureText: _toggleObscureText,
        authenticateWithPassword: _authenticate,
        authenticateWithBiometrics: _authenticateWithBiometrics,
      );
    } else if (_isInit) {
      return buildClassicLogin(
        context: context,
        usernameController: _usernameController,
        passwordController: _passwordController,
        isLoading: _isLoading,
        obscureText: _obscureText,
        toggleObscureText: _toggleObscureText,
        loginWithPassword: _authenticate,
      );
    } else {
      return const Center(child: CircularProgressIndicator());
    }
  }

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<ThemeMode>(
      valueListenable: appThemeMode,
      builder: (context, themeMode, _) {
        final isDark = themeMode == ThemeMode.dark;

        return Scaffold(
          appBar: AppBar(
            title: const Text('Login Page'),
            actions: [
              IconButton(
                icon: Icon(isDark ? Icons.light_mode : Icons.dark_mode),
                tooltip: isDark ? 'Passer en mode clair' : 'Passer en mode sombre',
                onPressed: () {
                  appThemeMode.value =
                      themeMode == ThemeMode.dark ? ThemeMode.light : ThemeMode.dark;
                },
              ),
            ],
          ),
          body: Padding(
            padding: const EdgeInsets.all(16.0),
            child: Form(
              key: _formKey,
              child: buildBodyContent(),
            ),
          ),
        );
      },
    );
  }
}