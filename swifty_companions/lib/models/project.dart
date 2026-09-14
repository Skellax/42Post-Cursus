class Project {
  final String name;
  final String status;
  final int? finalMark;
  final bool? validated;

  Project({
    required this.name,
    required this.status,
    required this.finalMark,
    required this.validated,
  });

  factory Project.fromJson(Map<String, dynamic> json) {
    return Project(
      name: json['name'] ?? 'Unknown project',
      status: json['status'] ?? 'in_progress',
      finalMark: json['final_mark'],
      validated: json['validated?'],
    );
  }

  factory Project.fromApiJson(Map<String, dynamic> json) {
    final projectData = json['project'] as Map<String, dynamic>? ?? {};
  

    return Project(
      name: projectData['name'] ?? 'Unknown project',
      status: json['status'] ?? 'in_progress',
      finalMark: json['final_mark'],
      validated: json['validated?'],

    );
  }

  bool get isCompleted => status == 'finished' && validated == true;

  bool get isValidated => validated == true;

  bool get isFailed => validated == false;
}