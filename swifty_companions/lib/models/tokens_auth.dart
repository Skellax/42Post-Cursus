class AuthTokens {
  final String accessToken;
  final String refreshToken;
  final DateTime accessTokenExpiration;

  AuthTokens({
    required this.accessToken,
    required this.refreshToken,
    required this.accessTokenExpiration,
  });

  bool get isAccessTokenExpired => DateTime.now().isAfter(accessTokenExpiration);

  
}