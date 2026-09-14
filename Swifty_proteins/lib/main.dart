import 'package:flutter/material.dart';
import 'package:swifty_proteins/view/login.dart';
import 'package:swifty_proteins/view/home.dart';
import 'package:swifty_proteins/view/test_scene.dart';
import 'package:swifty_proteins/view/protein_view.dart';
import 'package:swifty_proteins/models/molecule.dart';
import 'package:swifty_proteins/widgets/session_manager.dart';
import 'package:swifty_proteins/view/launch.dart';
import 'package:swifty_proteins/theme/app_theme.dart';

final GlobalKey<NavigatorState> navigatorKey = GlobalKey<NavigatorState>();

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<ThemeMode>(
      valueListenable: appThemeMode,
      builder: (context, themeMode, child) {
        return MaterialApp(
          navigatorKey: navigatorKey,
          title: 'Swifty_Proteins',
          themeMode: themeMode,
          theme: ThemeData(
            brightness: Brightness.light,
            primarySwatch: Colors.blue,
            scaffoldBackgroundColor: Colors.white,
            appBarTheme: const AppBarTheme(
              backgroundColor: Colors.blue,
              foregroundColor: Colors.white,
            ),
            cardColor: Colors.white,
            dialogTheme: const DialogThemeData(
              backgroundColor: Colors.white,
            ),
          ),
          darkTheme: ThemeData(
            brightness: Brightness.dark,
            primarySwatch: Colors.blue,
            scaffoldBackgroundColor: const Color(0xFF101828),
            appBarTheme: const AppBarTheme(
              backgroundColor: Color(0xFF111827),
              foregroundColor: Colors.white,
            ),
            cardColor: const Color(0xFF1F2937),
            dialogTheme: const DialogThemeData(
              backgroundColor: Color(0xFF1F2937),
            ),
          ),
          initialRoute: '/launch',
          routes: {
            '/launch': (context) => const LaunchView(),
            '/login': (context) => const LoginPage(),
            '/home': (context) => const HomePage(),
            '/test_scene': (context) => const TestScene(),
            '/protein_view': (context) {
              final args = ModalRoute.of(context)!.settings.arguments;
              if (args is! Map<String, dynamic> || !args.containsKey('molecule') || !args.containsKey('ligand')) {
                throw ArgumentError('Expected a Map<String, dynamic> with keys "molecule" and "ligand" for /protein_view route');
              }
              final molecule = args['molecule'];
              final ligand = args['ligand'];
              if (molecule is! Molecule || ligand is! String) {
                throw ArgumentError('Invalid types for "molecule", "ligand"');
              }
              return ProteinView(molecule: molecule, ligand: ligand);
            },
          },
          builder: (context, child) {
            return SessionManager(
              child: child!,
            );
          },
        );
      },
    );
  }
}