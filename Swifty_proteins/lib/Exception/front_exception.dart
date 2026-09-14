class FrontException implements Exception {
  final String message;
  final int code;
  FrontException(this.message, {this.code = 0});

  @override
  String toString() => message;
  int getCode() => code;
}