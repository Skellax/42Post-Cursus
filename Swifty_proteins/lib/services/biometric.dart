import 'package:local_auth/local_auth.dart';
import 'package:local_auth_android/local_auth_android.dart';

import 'log_service.dart';


class BiometricService {
  final LocalAuthentication _localAuth = LocalAuthentication();

  /// Checks if biometric authentication is available on the device.
  Future<bool> isBiometricAvailable() async {
    try {
      bool canCheckBiometrics = await _localAuth.canCheckBiometrics;
      bool isDeviceSupported = await _localAuth.isDeviceSupported();
      return canCheckBiometrics && isDeviceSupported;
    } catch (e, stackTrace) {
      LogService.error('Error checking biometric availability: ${e.toString()}', e, stackTrace);
      return false;
    }
      
  }

  /// Authenticates the user using biometric authentication.
  /// Returns true if authentication is successful, false otherwise.
  Future<bool> authenticate() async {
    try {
      bool authenticated = await _localAuth.authenticate(
        localizedReason: 'Please authenticate to log in',
        authMessages: [
          const AndroidAuthMessages(
            signInTitle: 'Biometric Authentication',
            cancelButton: 'Cancel',
          ),
        ],
        biometricOnly: true,
        sensitiveTransaction: true,
        persistAcrossBackgrounding: true,
      );
      return authenticated;
    } catch (e, stackTrace) {
      LogService.error('Error during biometric authentication: ${e.toString()}', e, stackTrace);
      return false;
    }
  }
}