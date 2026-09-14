// This is a basic Flutter widget test.
//
// To perform an interaction with a widget in your test, use the WidgetTester
// utility in the flutter_test package. For example, you can send tap and scroll
// gestures. You can also use WidgetTester to find child widgets in the widget
// tree, read text, and verify that the values of widget properties are correct.

import 'package:flutter_test/flutter_test.dart';
import 'package:swifty_companions/main.dart';
import 'package:swifty_companions/api/auth_call.dart';
import 'package:swifty_companions/models/tokens_auth.dart';

void main() {
  final AuthService authService = AuthService();
  final tokens = AuthTokens(accessToken: 'dummy_access_token', refreshToken: 'dummy_refresh_token', accessTokenExpiration: DateTime.now().add(const Duration(hours: 1)));
  testWidgets('app builds and shows search screen', (WidgetTester tester) async {
    await tester.pumpWidget(MyApp(authService: authService, tokens: tokens));

    expect(find.text('Search User'), findsOneWidget);
  });
}
