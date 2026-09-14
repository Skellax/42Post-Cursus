import 'atom.dart';
import 'bond.dart';

class Molecule {
  final List<Atom> atoms;
  final List<Bond> bonds;

  Molecule({
    required this.atoms,
    required this.bonds,
  });
}