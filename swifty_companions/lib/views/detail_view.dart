import 'package:flutter/material.dart';
import '../models/user.dart';
import '../widgets/header_info.dart';
import '../widgets/skills_radar.dart';
import '../widgets/project_list.dart';

class DetailView extends StatelessWidget {
  final User user;
  final String? token;

  const DetailView({super.key, required this.user, required this.token});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text(user.login),
      ),
      body: Container(
        decoration: BoxDecoration(
          gradient: LinearGradient(
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
            colors: [
              Colors.grey.shade100,
              Colors.blue.shade400
            ],
          ),
        ),
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16.0),
          child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            HeaderInfo(user: user),
            const SizedBox(height: 20),

            SkillsRadar(skills: user.skills),
            const SizedBox(height: 20),

            ProjectList(projects: user.projects),
          ],
          ),
        ),
      ),
    );
  }
}
