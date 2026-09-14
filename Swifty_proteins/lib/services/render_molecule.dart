import 'package:flutter/material.dart';
import 'package:flutter_scene/scene.dart';
import 'package:vector_math/vector_math.dart' as vm;
import 'cpk_services.dart';

// Modeles molecules, atome et bond
import 'package:swifty_proteins/models/molecule.dart';
import 'package:swifty_proteins/models/atom.dart';
import 'package:swifty_proteins/models/bond.dart';

import 'package:swifty_proteins/services/log_service.dart';
import 'package:swifty_proteins/utils/atom_radius.dart';

class RenderMoleculeService {
  final Scene scene;

  RenderMoleculeService(this.scene);


  /// Retourne le facteur métallique associé à un élément chimique.
  double mettalicFor(String element) {
    String elementUpper = element.trim().toUpperCase();
    switch (elementUpper) {
      case 'H':
      case 'C':
      case 'N':
      case 'O':
      case 'F':
      case 'P':
      case 'S':
      case 'CL':
      case 'SE':
      case 'BR':
      case 'I':
      case 'HE':
      case 'NE':
      case 'AR':
      case 'KR':
      case 'XE':
      case 'RN':
        return 0.0;
      default: return 0.8; 
    }
  }

  /// Retourne la rugosité associée à un élément chimique.
  double roughnessFor(String element) {
    String elementUpper = element.trim().toUpperCase();
    switch (elementUpper) {
      case 'H': return 0.9;
      case 'C': return 0.8;
      case 'N': return 0.7;
      case 'O': return 0.8;
      case 'F': return 0.9;
      case 'P': return 0.6;
      case 'S': return 0.7;
      case 'CL': return 0.9;
      case 'BR': return 0.9;
      case 'I': return 0.9;
      case 'FE': return 0.4;
      case 'AG': return 0.2;
      case 'PT': return 0.2;
      case 'AU': return 0.2;
      case 'ZN': return 0.3;
      case 'MG': return 0.3;
      case 'CU': return 0.3;
      case 'CR': return 0.3;
      case 'CO': return 0.3;
      case 'NI': return 0.3;
      default: return 0.8;
    }
  }

  /// Calcule le centre d'une liste de positions 3D.
  vm.Vector3 comuteCenter(List<vm.Vector3> positions) {
    final center = vm.Vector3.zero();
    for (var pos in positions) {
      center.add(pos);
    }
    center.scale(1.0 / positions.length);
    return center;
  }

  /// Affiche un widget d'information sur un atome lorsqu'il est sélectionné.
  void showAtomInfo(String atomElement, BuildContext context) {
    showDialog(
      context: context,
      builder: (BuildContext context) {
        return AlertDialog(
          title: Text('Atom Information'),
          content: Text('Element: $atomElement'),
          actions: [
            TextButton(
              onPressed: () => Navigator.of(context).pop(),
              child: Text('Close'),
            ),
          ],
        );
      },
    );
  }

 


  /// Crée la représentation visuelle d'un atome dans la scène 3D.
  void createAtomVisual(Atom atom, vm.Vector3 scaledPosition) {
    final color = cpkColor(atom.element);
    final metallic = mettalicFor(atom.element);
    final roughness = roughnessFor(atom.element);
    final radius = cpkRadius(atom.element);

    final atomGeometry = SphereGeometry(radius: radius, segments: 16, rings: 8);
    final atomMaterial = PhysicallyBasedMaterial()
      ..baseColorFactor = color
      ..metallicFactor = metallic
      ..roughnessFactor = roughness;

    final mesh = Mesh(atomGeometry, atomMaterial);
    final nodeAtome = Node(name: 'element_${atom.element}', mesh: mesh);
    nodeAtome.position = scaledPosition;
    scene.add(nodeAtome);
  }


  /// Crée la représentation visuelle d'une liaison dans la scène 3D.
  void createBondVisual(vm.Vector3 posA, vm.Vector3 posB, Bond bond) {
    final radius = 0.07; // Réduit pour être plus fin que l'hydrogène (0.18)
    final color = vm.Vector4(0.1, 0.1, 0.1, 1.0); // gris foncé pour les liaisons
    
    // Calcul de la direction et de la distance
    final direction = posB - posA;
    final height = direction.length;
    
    if (height < 0.001) return; // Sécurité si les atomes sont superposés

    final bondGeometry = CylinderGeometry(
      bottomRadius: radius, 
      topRadius: radius, 
      height: height, 
      radialSegments: 12
    );
    
    final bondMaterial = PhysicallyBasedMaterial()
      ..baseColorFactor = color
      ..metallicFactor = 0.0
      ..roughnessFactor = 0.7;

    final bondMesh = Mesh(bondGeometry, bondMaterial);
    final bondNode = Node(name: 'bond_${bond.id}', mesh: bondMesh);
    
    // Positionner au milieu exact des deux atomes mis à l'échelle
    bondNode.position = (posA + posB) * 0.5;

    // --- CALCUL DE LA ROTATION POUR ORIENTER LE CYLINDRE (D'ORIGINE AXE Y) ---
    final dirNormalized = direction.normalized();
    // Le cylindre natif pointe vers le haut (0, 1, 0)
    final up = vm.Vector3(0.0, 1.0, 0.0); 
    
    // Calcul du quaternion de rotation de 'up' vers 'dirNormalized'
    final rotation = vm.Quaternion.fromTwoVectors(up, dirNormalized);
    bondNode.rotation = rotation;

    scene.add(bondNode);
  }

  void createMoleculeVisual(Molecule molecule) {
    // Stockage des positions mises à l'échelle pour éviter les recalculs et les bugs d'alignement
    final Map<String, vm.Vector3> scaledPositions = {};

    final rawPositions = molecule.atoms.map(
      (a) => vm.Vector3(a.cartnX, a.cartnY, a.cartnZ) * 0.5).toList();

    final center = comuteCenter(rawPositions);
    for (var atom in molecule.atoms) {
      // Application uniforme du facteur d'échelle 0.5 dès le départ
      final rowPos = vm.Vector3(atom.cartnX, atom.cartnY, atom.cartnZ);
      final centeredPos = rowPos - center;
      final scaledPos = centeredPos * 0.5;
      scaledPositions[atom.atomId] = scaledPos;
      createAtomVisual(atom, scaledPos);
    }

    if (molecule.bonds.isEmpty) {
      LogService.info('ligand  has no bonds.'); // Log pour le débogage
      return; // On ne crée pas de liaisons si la liste est vide
    } else {
      for (var bond in molecule.bonds) {
      final posA = scaledPositions[bond.atomId1];
      final posB = scaledPositions[bond.atomId2];
      
      if (posA != null && posB != null) {
        createBondVisual(posA, posB, bond);
      }
      }
    }  
  }
}
