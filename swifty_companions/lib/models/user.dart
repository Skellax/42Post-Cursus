import 'skill.dart';
import 'project.dart';

class User {
  final String login;
  final String email;
  final double level;
  final String location;
  final int wallet;
  final String imageUrl;
  final List<Skill> skills;
  final List<Project> projects;

  User({
    required this.login,
    required this.email,
    required this.level,
    required this.location,
    required this.wallet,
    required this.imageUrl,
    required this.skills,
    required this.projects,
  });

  factory User.fromJson(Map<String, dynamic> json) {
    return User(
      login: json['login'] ?? '',
      email: json['email'] ?? '',
      level: (json['level'] ?? 0).toDouble(),
      location: json['location'] ?? 'Unavailable',
      wallet: json['wallet'] ?? 0,
      imageUrl: json['image_url'] ?? '',
      skills: ((json['skills'] ?? []) as List<dynamic>)
          .map((skillJson) => Skill.fromJson(skillJson))
          .toList(),
      projects: ((json['projects'] ?? []) as List<dynamic>)
          .map((projectJson) => Project.fromJson(projectJson))
          .toList(),
    );
  }

  factory User.fromApiJson(Map<String, dynamic> json) {
    final cursusUsers = (json['cursus_users'] as List<dynamic>? ?? [])
        .whereType<Map<String, dynamic>>()
        .toList();

    Map<String, dynamic> selectedCursus = {};
    if (cursusUsers.isNotEmpty) {
      selectedCursus = cursusUsers.firstWhere(
        (cursusUser) {
          final cursus = cursusUser['cursus'] as Map<String, dynamic>?;
          final slug = (cursus?['slug'] ?? '').toString().toLowerCase();
          final name = (cursus?['name'] ?? '').toString().toLowerCase();
          return slug == '42' || name == '42';
        },
        orElse: () => cursusUsers.firstWhere(
          (cursusUser) {
            final endAt = cursusUser['end_at'];
            final cursus = cursusUser['cursus'] as Map<String, dynamic>?;
            final slug = (cursus?['slug'] ?? '').toString().toLowerCase();
            return endAt == null && !slug.startsWith('piscine');
          },
          orElse: () => cursusUsers.first,
        ),
      );
    }

    final selectedCursusId = selectedCursus['cursus_id'] as int?;
    final skillsList = ((selectedCursus['skills'] ?? []) as List<dynamic>);
    final projectsList = ((json['projects_users'] ?? []) as List<dynamic>)
        .whereType<Map<String, dynamic>>()
        .where((project) {
          if (selectedCursusId == null) {
            return true;
          }
          final cursusIds = (project['cursus_ids'] as List<dynamic>? ?? [])
              .whereType<int>()
              .toList();
          return cursusIds.isEmpty || cursusIds.contains(selectedCursusId);
        })
        .toList();

    final imageObject = json['image'] as Map<String, dynamic>?;
    final imageLink = imageObject?['link']?.toString();
    final imageUrl = imageLink ?? (json['image_url'] ?? '').toString();

    return User(
      login: json['login'] ?? '',
      email: json['email'] ?? '',
      level: (selectedCursus['level'] ?? 0).toDouble(),
      location: json['location'] ?? 'Unavailable',
      wallet: json['wallet'] ?? 0,
      imageUrl: imageUrl,
      skills: skillsList.map((skillJson) => Skill.fromJson(skillJson)).toList(),
      projects: projectsList
          .map((projectJson) => Project.fromApiJson(projectJson))
          .toList(),
    );
  }
}