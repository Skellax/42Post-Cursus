import 'package:flutter/material.dart';
import '../models/project.dart';


class ProjectList extends StatefulWidget {
  final List<Project> projects;

  const ProjectList({super.key, required this.projects});

  @override
  State<ProjectList> createState() => _ProjectListState();
}

class _ProjectListState extends State<ProjectList> {
  bool showSuccess = true;

  @override
  Widget build(BuildContext context) {
    final successProjects = widget.projects.where((p) => p.isCompleted).toList();
    final failedProjects = widget.projects.where((p) => p.isFailed).toList();

    final displayedProjects = showSuccess ? successProjects : failedProjects;

    return Column(
      children: [
        ElevatedButton(
          onPressed: () {
            setState(() {
              showSuccess = !showSuccess;
            });
          },
          child: Text(showSuccess ? "Show failed" : "Show success"),

        ),
        SizedBox(
          height: 300,
          child: ListView.builder(
            itemCount: displayedProjects.length,
            itemBuilder: (context, index) {
              final project = displayedProjects[index];
              return Container(
                margin: const EdgeInsets.symmetric(vertical: 8.0),
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  border: Border(
                    bottom: BorderSide(color: Colors.blue.shade800),
                  ),
               ),
                child: Row(
                  children: [
                    Expanded(
                      child: Text(
                        project.name,
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: TextStyle(color: Colors.blue.shade900, fontSize: 16),
                      ),
                    ),
                    const SizedBox(width: 12),
                    Text(
                      '${project.finalMark}',
                      style: showSuccess
                          ? TextStyle(color: Colors.green.shade800, fontSize: 16)
                          : TextStyle(color: Colors.red.shade400, fontSize: 16),
                    ),
                    const SizedBox(width: 8),
                    Icon(
                      showSuccess ? Icons.check : Icons.close,
                      color: showSuccess ? Colors.green.shade800 : Colors.red.shade400,
                    ),
                  ],
                ),
              );
            },
          ),
        ),
      ],
    );
  }
}