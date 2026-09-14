import 'package:flutter/material.dart';


class LigandsList extends StatelessWidget {
  final List<String> ligands;
  final Function(String) onLigandTap;
  final bool Function(String) isFavorite;

  const LigandsList({
    super.key,
    required this.ligands,
    required this.onLigandTap,
    required this.isFavorite,
  });

  @override
  Widget build(BuildContext context) {
    if (ligands.isEmpty) {
      return const Center(
        child: Text('No ligands found.'),
      );
    }

    return ListView.builder(
      itemCount: ligands.length,
      itemBuilder: (context, index) {
        final ligand = ligands[index];

        return Card(
          key: ValueKey(ligand),
          elevation: 2,
          margin: const EdgeInsets.symmetric(vertical: 6, horizontal: 4),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(12),
          ),
          child: ListTile(
            contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            leading: const Icon(Icons.science, color: Colors.blue),
            title: Text(
              ligand,
              style: const TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.w500,
                color: Colors.lightBlueAccent
              ),
            ),
            onTap: () {
              onLigandTap(ligand);
            },
            trailing: Icon(
              isFavorite(ligand) ? Icons.star : Icons.star_border,
              color: isFavorite(ligand) ? Colors.yellow.shade700 : null,
            ),
          ),
        );
      },
    );
  }
}
