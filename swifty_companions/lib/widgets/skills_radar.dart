
import 'package:fl_chart/fl_chart.dart';
import 'package:flutter/material.dart';
import '../models/skill.dart';

class SkillsRadar extends StatelessWidget {
  final List<Skill> skills;

  const SkillsRadar({super.key, required this.skills});

  int _skillPercent(double level) {
    final fractionalPart = level - level.floor();
    return (fractionalPart * 100).round();
  }

// Permet de diviser le texte en plusieurs lignes si nécessaire
  String _wrapLabel(String label) {
    final words = label.split(RegExp(r'\s+'));
    if (words.length <= 1) {
      return label;
    }

    final lines = <String>[];
    String current = '';

    for (final word in words) {
      final candidate = current.isEmpty ? word : '$current $word';
      if (candidate.length > 10 && current.isNotEmpty) {
        lines.add(current);
        current = word;
      } else {
        current = candidate;
      }
    }

    if (current.isNotEmpty) {
      lines.add(current);
    }

    return lines.join('\n');
  }

  @override
  Widget build(BuildContext context) {
    if (skills.isEmpty) {
      return Container(
        width: double.infinity,
        padding: const EdgeInsets.all(18),
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(20),
          boxShadow: [
            BoxShadow(
              color: Colors.blue.withOpacity(0.08),
              blurRadius: 16,
              offset: const Offset(0, 10),
            ),
          ],
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text(
              "SKILLS",
              style: TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w800,
                color: Color(0xFF1F2A44),
                letterSpacing: 0.8,
              ),
            ),
            const SizedBox(height: 12),
            Text(
              'No skills available.',
              style: TextStyle(
                color: Colors.grey.shade700,
                fontSize: 14,
              ),
            ),
          ],
        ),
      );
    }

    final sorted = [...skills]..sort((a, b) => b.level.compareTo(a.level));
    final values = sorted.map((s) => s.level).toList();
    final labels = sorted.map((s) => s.name).toList();
    final maxValue = values.reduce((a, b) => a > b ? a : b);
    final radarMax = maxValue > 0 ? maxValue * 1.25 : 1.0;

    return Container(
      width: double.infinity,
      padding: const EdgeInsets.all(18),
      decoration: BoxDecoration(
        color: Colors.blue.shade100.withOpacity(0.2),
        borderRadius: BorderRadius.circular(22),
        boxShadow: [
          BoxShadow(
            color: Colors.blue.withOpacity(0.08),
            blurRadius: 18,
            offset: const Offset(0, 10),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Text(
            "SKILLS",
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w800,
              color: Color(0xFF1F2A44),
              letterSpacing: 0.8,
            ),
          ),
          const SizedBox(height: 14),
          SizedBox(
            height: 230,
            child: RadarChart(
              RadarChartData(
                radarShape: RadarShape.polygon,
                radarBorderData:  BorderSide(
                  color: Colors.blue.shade900,
                  width: 1.2,
                ),
                gridBorderData:  BorderSide(
                  color: Colors.blue.shade200,
                  width: 1,
                ),
                tickCount: 4,
                ticksTextStyle:  TextStyle(
                  color: Colors.blue.shade900,
                  fontSize: 8,
                  fontWeight: FontWeight.w600,
                ),
                tickBorderData:  BorderSide(
                  color: Colors.blue.shade300,
                  width: 2,
                ),
                titleTextStyle:  TextStyle(
                  color: Colors.blue.shade900,
                  fontSize: 6,
                  fontWeight: FontWeight.w700,
                  height: 1.1,
                  textBaseline: TextBaseline.alphabetic,
                ),
                getTitle: (index, angle) => RadarChartTitle(
                  text: _wrapLabel(labels[index]),
                  angle: 0,
                  positionPercentageOffset: 0.28,
                ),
                titlePositionPercentageOffset: 0.12,
                dataSets: [
                  RadarDataSet(
                    dataEntries: List.generate(
                      labels.length,
                      (index) => RadarEntry(value: radarMax),
                    ),
                    borderColor:  Colors.blue.shade200,
                    fillColor: Colors.blue.shade200.withOpacity(0.1),
                    borderWidth: 1,
                    entryRadius: 0,
                  ),
                  RadarDataSet(
                    dataEntries: values
                        .map((value) => RadarEntry(value: value))
                        .toList(),
                    borderColor: const Color(0xFF2563EB),
                    fillColor: const Color(0xFF2563EB).withOpacity(0.35),
                    borderWidth: 2.5,
                    entryRadius: 4,
                  ),
                ],
              ),
            ),
          ),
          const SizedBox(height: 16),
          Builder(
            builder: (context) {
              return Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: sorted.map((skill) {
                final percent = _skillPercent(skill.level);
                final levelText = skill.level.toStringAsFixed(0);
                double progress = skill.level - skill.level.floor();
                return ClipRRect(
                borderRadius: BorderRadius.circular(6),
                child: Stack(
                  alignment: Alignment.center,
                  children: [
                    LinearProgressIndicator(
                        value: progress,
                        semanticsLabel: '${skill.name} Progress',
                        semanticsValue: '$percent%',
                        minHeight: 18.0,
                        backgroundColor: Colors.grey.shade300,
                        valueColor:  AlwaysStoppedAnimation<Color>(Colors.blue.shade200),
                      ),
                      Padding(
                        padding: const EdgeInsets.symmetric(horizontal: 12.0),
                        child: Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                              Text(
                                skill.name,
                                style: TextStyle(
                                  color: Colors.blue.shade900,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                              Text(
                                '$levelText ($percent%)',
                                style: TextStyle(
                                  color: Colors.blue.shade900,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ],
                          ),
                        ),
                      ],
                    ),
                  );
                }).toList(),
              );
            },
          ),
        ],
      ),
    );
  }
}
