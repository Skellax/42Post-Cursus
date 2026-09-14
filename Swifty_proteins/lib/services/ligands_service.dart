import 'package:flutter/services.dart' show rootBundle;
import 'package:dio/dio.dart';
import 'package:swifty_proteins/Exception/front_exception.dart';

import '../models/molecule.dart';
import '../models/atom.dart';
import '../models/bond.dart';
import 'log_service.dart';

class LigandsService {
  /// Charge la liste des ligands depuis le fichier assets/ligands/ligands.txt.
  Future<List<String>> loadLigands() async {
    try {
      final String ligandsData = await rootBundle.loadString('assets/ligands/ligands.txt');
      final List<String> ligandsList = ligandsData
          .split('\n')
          .map((ligand) => ligand.trim())
          .where((ligand) => ligand.isNotEmpty)
          .toList();
      return ligandsList;
    } catch (e, stackTrace) {
      LogService.error('Error loading ligands: ${e.toString()}', e, stackTrace);
      return [];
    }
  }

  /// Filtre la liste des ligands en fonction du terme de recherche.
  List<String> loadLigandsFromSearch(String searchTerm, List<String> ligands) {
    try {
      final List<String> filteredLigands = ligands
          .where((ligand) => ligand.toLowerCase().contains(searchTerm.toLowerCase()))
          .toList();
      return filteredLigands;
    } catch (e, stackTrace) {
      LogService.error('Error searching ligands: ${e.toString()}', e, stackTrace);
      return [];
    }
  }

  /// Fetch les donnees CIF d'un ligand depuis le serveur RCSB.
  Future<String?> fetchLigand(String ligand) async {
    try {
      final response = await Dio().get('https://files.rcsb.org/ligands/view/$ligand.cif',
      options: Options(
        sendTimeout: Duration(milliseconds: 5000),
        receiveTimeout: Duration(milliseconds: 5000),
      ),
      );
      return response.data;
    } on DioException  catch (e) {
      if (e.type == DioExceptionType.connectionError) {
        throw FrontException('No internet connection. Please check your network');
      } else if (e.response?.statusCode == 404) {
        throw FrontException('Ligand not found (404). This ligand may not exist in the database', code: 404);
      } else if (e.type == DioExceptionType.receiveTimeout) {
        throw FrontException('Request timed out. Please try again later');
      } else if (e.response != null ) {
        throw FrontException('Failed to parse ligand data: ${e.response?.statusCode}');
      } else {
        throw FrontException('Failed to parse ligand data. The file may be corrupted');
      }
    } catch (e, stackTrace) {
      LogService.error('Unexpected error fetching ligand: ${e.toString()}', e, stackTrace);
      throw FrontException('Unexpected error fetching ligand: ${e.toString()}');
    }
  }

  /// Split une ligne de donnees CIF en valeurs individuelles.
  String extractValue(String line) {
    final parts = tokenizeCifLine(line);
    if (parts.length < 2) {
      throw FormatException('Invalid line format: $line');
    }
    return parts[1];
  }

  /// Split une ligne de donnees CIF en valeurs individuelles.
  List<String> splitValues(String line) {
    return tokenizeCifLine(line);
  }

  /// Tokenize une ligne CIF en respectant les valeurs entre guillemets.
  List<String> tokenizeCifLine(String line) {
    final tokens = <String>[];
    final buffer = StringBuffer();
    bool inQuote = false;
    String quoteChar = '';

    for (int i = 0; i < line.length; i++) {
      final ch = line[i];

      if (inQuote) {
        if (ch == quoteChar) {
          inQuote = false;
        } else {
          buffer.write(ch);
        }
        continue;
      }

      if (ch == '"' || ch == "'") {
        inQuote = true;
        quoteChar = ch;
        continue;
      }

      if (RegExp(r'\s').hasMatch(ch)) {
        if (buffer.isNotEmpty) {
          tokens.add(buffer.toString());
          buffer.clear();
        }
      } else {
        buffer.write(ch);
      }
    }

    if (buffer.isNotEmpty) {
      tokens.add(buffer.toString());
    }

    return tokens;
  }

  /// Convertit les donnees de boucle d'atomes en une liste d'objets Atom.
  List<Atom> convertAtomLoop(List<String> headers, List<List<String>> data) {
    double parseCoordinate(Map<String, String> atomData, String idealKey, String modelKey) {
      final ideal = double.tryParse(atomData[idealKey] ?? '');
      if (ideal != null) return ideal;
      final model = double.tryParse(atomData[modelKey] ?? '');
      return model ?? 0.0;
    }

    final List<Atom> atoms = [];
    for (var row in data) {
      final Map<String, String> atomData = {};
      for (int i = 0; i < headers.length && i < row.length; i++) {
        atomData[headers[i]] = row[i];
      }
      atoms.add(
        Atom(
          id: atomData['_chem_comp_atom.comp_id'] ?? '',
          atomId: atomData['_chem_comp_atom.atom_id'] ?? '',
          element: atomData['_chem_comp_atom.type_symbol'] ?? '',
          cartnX: parseCoordinate(
            atomData,
            '_chem_comp_atom.pdbx_model_Cartn_x_ideal',
            '_chem_comp_atom.model_Cartn_x',
          ),
          cartnY: parseCoordinate(
            atomData,
            '_chem_comp_atom.pdbx_model_Cartn_y_ideal',
            '_chem_comp_atom.model_Cartn_y',
          ),
          cartnZ: parseCoordinate(
            atomData,
            '_chem_comp_atom.pdbx_model_Cartn_z_ideal',
            '_chem_comp_atom.model_Cartn_z',
          ),
        ),
      );
    }
    return atoms;
  }

  Atom? convertSingleAtom(Map<String, String> atomData) {
    final atomId = atomData['_chem_comp_atom.atom_id'];
    final compId = atomData['_chem_comp_atom.comp_id'] ?? '';
    final element = atomData['_chem_comp_atom.type_symbol'] ?? '';

    if (atomId == null || element.isEmpty) {
      return null;
    }

    double parseCoordinate(String idealKey, String modelKey) {
      final ideal = double.tryParse(atomData[idealKey] ?? '');
      if (ideal != null) return ideal;
      final model = double.tryParse(atomData[modelKey] ?? '');
      return model ?? 0.0;
    }

    return Atom(
      id: compId,
      atomId: atomId,
      element: element,
      cartnX: parseCoordinate(
        '_chem_comp_atom.pdbx_model_Cartn_x_ideal',
        '_chem_comp_atom.model_Cartn_x',
      ),
      cartnY: parseCoordinate(
        '_chem_comp_atom.pdbx_model_Cartn_y_ideal',
        '_chem_comp_atom.model_Cartn_y',
      ),
      cartnZ: parseCoordinate(
        '_chem_comp_atom.pdbx_model_Cartn_z_ideal',
        '_chem_comp_atom.model_Cartn_z',
      ),
    );
  }

  /// Convertit les donnees de boucle de liaisons en une liste d'objets Bond.
  List<Bond> convertBondLoop(List<String> headers, List<List<String>> data) {
    final List<Bond> bonds = [];
    for (var row in data) {
      final Map<String, String> bondData = {};
      for (int i = 0; i < headers.length && i < row.length; i++) {
        bondData[headers[i]] = row[i];
      }
      bonds.add(
        Bond(
          id: bondData['_chem_comp_bond.id'] ?? '',
          atomId1: bondData['_chem_comp_bond.atom_id_1'] ?? '',
          atomId2: bondData['_chem_comp_bond.atom_id_2'] ?? '',
          order: bondData['_chem_comp_bond.value_order'] ?? '',
        ),
      );
    }
    return bonds;
  }

  Bond? convertSingleBond(Map<String, String> bondData) {
    final atomId1 = bondData['_chem_comp_bond.atom_id_1'];
    final atomId2 = bondData['_chem_comp_bond.atom_id_2'];
    if (atomId1 == null || atomId2 == null) {
      return null;
    }

    return Bond(
      id: bondData['_chem_comp_bond.id'] ?? '',
      atomId1: atomId1,
      atomId2: atomId2,
      order: bondData['_chem_comp_bond.value_order'] ?? '',
    );
  }

  /// Parse les donnees CIF pour creer un objet Molecule.
  Molecule parseCifData(String cifData) {
    final List<Atom> atoms = [];
    final List<Bond> bonds = [];

    final lines = cifData.split('\n');
    final singleAtomData = <String, String>{};
    final singleBondData = <String, String>{};

    bool hasAtomLoop = false;
    bool hasBondLoop = false;

    int i = 0;
    while (i < lines.length) {
      final line = lines[i].trim();

      if (line.isEmpty || line == '#') {
        i++;
        continue;
      }

      if (line == 'loop_') {
        i++;
        final headers = <String>[];

        while (i < lines.length) {
          final headerLine = lines[i].trim();
          if (headerLine.startsWith('_')) {
            headers.add(headerLine);
            i++;
            continue;
          }
          break;
        }

        if (headers.isEmpty) {
          continue;
        }

        final isAtomLoop = headers.every((h) => h.startsWith('_chem_comp_atom.'));
        final isBondLoop = headers.every((h) => h.startsWith('_chem_comp_bond.'));
        final rows = <List<String>>[];

        while (i < lines.length) {
          final dataLine = lines[i].trim();

          if (dataLine.isEmpty || dataLine == '#') {
            i++;
            if (dataLine == '#') break;
            continue;
          }

          if (dataLine == 'loop_' || dataLine.startsWith('_')) {
            break;
          }

          final tokens = splitValues(dataLine);
          if (tokens.length >= headers.length) {
            rows.add(tokens.sublist(0, headers.length));
          }
          i++;
        }

        if (isAtomLoop) {
          hasAtomLoop = true;
          atoms.addAll(convertAtomLoop(headers, rows));
        } else if (isBondLoop) {
          hasBondLoop = true;
          bonds.addAll(convertBondLoop(headers, rows));
        }

        continue;
      }

      if (line.startsWith('_chem_comp_atom.')) {
        final tokens = tokenizeCifLine(line);
        if (tokens.length >= 2) {
          singleAtomData[tokens[0]] = tokens[1];
        }
        i++;
        continue;
      }

      if (line.startsWith('_chem_comp_bond.')) {
        final tokens = tokenizeCifLine(line);
        if (tokens.length >= 2) {
          singleBondData[tokens[0]] = tokens[1];
        }
        i++;
        continue;
      }

      i++;
    }

    if (!hasAtomLoop) {
      final atom = convertSingleAtom(singleAtomData);
      if (atom != null) {
        atoms.add(atom);
      }
    }

    if (!hasBondLoop) {
      final bond = convertSingleBond(singleBondData);
      if (bond != null) {
        bonds.add(bond);
      }
    }

    return Molecule(atoms: atoms, bonds: bonds);
  }
}
