import 'package:flutter_appauth/flutter_appauth.dart';
import 'package:flutter_dotenv/flutter_dotenv.dart';
import '../models/tokens_auth.dart';

class AuthService {
  final FlutterAppAuth _appAuth = FlutterAppAuth();
  AuthTokens? _tokens;

  AuthTokens? get tokens => _tokens;

  Future<AuthTokens> authenticate() async {
    final clientId = dotenv.env['CLIENT_ID']!;
    final clientSecret = dotenv.env['CLIENT_SECRET']!;
    final redirectUri = dotenv.env['REDIRECT_URI']!;

    final result = await _appAuth.authorizeAndExchangeCode(
      AuthorizationTokenRequest(
        clientId,
        redirectUri,
        clientSecret: clientSecret,
        scopes: ['public'],
        serviceConfiguration: const AuthorizationServiceConfiguration(
          authorizationEndpoint: 'https://api.intra.42.fr/oauth/authorize',
          tokenEndpoint: 'https://api.intra.42.fr/oauth/token',
        ),
      ),
    );

    _tokens = AuthTokens(
      accessToken: result.accessToken!,
      refreshToken: result.refreshToken!,
      accessTokenExpiration: result.accessTokenExpirationDateTime!,
    );

    print(" Token créé");
    print(" Expire à : ${_tokens!.accessTokenExpiration}");
    print(" Refresh token : ${_tokens!.refreshToken}");

    return _tokens!;
  }

  Future<AuthTokens> refresh() async {
    if (_tokens == null) {
      return authenticate();
    }

    print(" Refreshing token…");

    final clientId = dotenv.env['CLIENT_ID']!;
    final clientSecret = dotenv.env['CLIENT_SECRET']!;
    final redirectUri = dotenv.env['REDIRECT_URI']!;

    final response = await _appAuth.token(
      TokenRequest(
        clientId,
        redirectUri,
        clientSecret: clientSecret,
        refreshToken: _tokens!.refreshToken,
        scopes: ['public'],
        serviceConfiguration: const AuthorizationServiceConfiguration(
          authorizationEndpoint: 'https://api.intra.42.fr/oauth/authorize',
          tokenEndpoint: 'https://api.intra.42.fr/oauth/token',
        ),
      ),
    );

    _tokens = AuthTokens(
      accessToken: response.accessToken!,
      refreshToken: response.refreshToken ?? _tokens!.refreshToken,
      accessTokenExpiration: response.accessTokenExpirationDateTime!,
    );

    print(" Nouveau token : ${_tokens!.accessToken}");
    print(" Nouvelle expiration : ${_tokens!.accessTokenExpiration}");

    return _tokens!;
  }

  Future<String> ensureValidToken() async {
    if (_tokens == null) {
      return (await authenticate()).accessToken;
    }

    if (_tokens!.isAccessTokenExpired) {
      return (await refresh()).accessToken;
    }

    return _tokens!.accessToken;
  }
}
