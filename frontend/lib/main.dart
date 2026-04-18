import 'package:flutter/material.dart';
import 'package:frontend/core/session_manager.dart';
import 'package:frontend/screens/beranda_screen.dart';
import 'package:frontend/screens/menu_screen.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'Dua Putra Diesel',
      home: FutureBuilder<bool>(
        future: SessionManager.hasToken(),
        builder: (context, snapshot) {
          if (snapshot.connectionState == ConnectionState.waiting) {
            return const Scaffold(
              body: Center(child: CircularProgressIndicator()),
            );
          }

          if (snapshot.hasData) {
            final bool isLoggedIn = snapshot.data!;
            return isLoggedIn ? const BerandaScreen() : const MenuScreen();
          }

          return const MenuScreen();
        },
      ),
    );
  }
}
