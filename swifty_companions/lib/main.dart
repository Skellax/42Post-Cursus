import 'package:flutter/material.dart';
import 'package:flutter_dotenv/flutter_dotenv.dart';
import 'api/auth_call.dart';
import 'views/search_view.dart';
import 'views/detail_view.dart';
import 'models/user.dart';
import 'models/tokens_auth.dart';

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();

  try {
    await dotenv.load(fileName: ".env");
  } catch (e) {
    debugPrint('Unable to load .env: $e');
  }

  final AuthService authService = AuthService();
  final tokens = await authService.authenticate();

  runApp(MyApp(authService: authService, tokens: tokens));
}

class MyApp extends StatelessWidget {
  final AuthTokens tokens;
  final AuthService authService;

  const MyApp({super.key, required this.authService, required this.tokens});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Swifty_Companions',
      theme: ThemeData(
        useMaterial3: true,
        colorScheme: ColorScheme.fromSeed(
          seedColor: const Color(0xFF2563EB),
          brightness: Brightness.light,
  
        ),
      ),
      home: SearchView(
        authService: authService,
        tokens: tokens,
      ),
      routes: {
        '/detail': (context) {
          final args = ModalRoute.of(context)!.settings.arguments as Map;
          return DetailView(
            user: args['user'] as User,
            token: args['token'] as String,
          );
        },
      },
    );
  }
}