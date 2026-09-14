class Skill {
  final String name;
  final double level;

  Skill({
    required this.name,
    required this.level,
  });

  factory Skill.fromJson(Map<String, dynamic> json) {
    return Skill(
      name: json['name'] ?? 'Unknown',
      level: (json['level'] ?? 0).toDouble(),
    );
  }
}