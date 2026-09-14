import 'package:flutter/material.dart';
import 'package:swifty_proteins/Exception/front_exception.dart';
import 'package:swifty_proteins/theme/app_theme.dart';
import 'package:swifty_proteins/widgets/ligands/ligands_list.dart';
import 'package:swifty_proteins/widgets/ligands/search_ligands.dart';
import 'package:swifty_proteins/services/ligands_service.dart';
import 'package:swifty_proteins/services/favorite_service.dart';
import 'package:swifty_proteins/helpers/app_snack_bar.dart';



import 'package:swifty_proteins/services/log_service.dart';

class HomePage extends StatefulWidget {
  const HomePage({super.key});

  @override
  State<HomePage> createState() => _HomePageState();
}


class _HomePageState extends State<HomePage> {
  late List<String> _allLigands = [];
  Set<String> _favoriteLigands = {};
  List<String> _filteredLigands  = [];
  late final SearchController _searchController = SearchController();

  bool _isLoading = false;

  bool _showOnlyFavorites = false;


  @override
  void initState() {
    super.initState();
    _loadFavoriteLigands();
    LigandsService().loadLigands().then((list) {
      setState(() {
        _allLigands = list;
        _filteredLigands = list;
      });
    });
  }


  
  

  @override
  void didChangeDependencies() {
    super.didChangeDependencies();
    _loadFavoriteLigands();
  }

  Future<void> _loadFavoriteLigands() async {
    final favoriteList = await FavoriteService().getFavorites();
    setState(() {
      _favoriteLigands = favoriteList;
    });
  }

  void searchLigands(String searchTerm) {
    setState(() {
      if (searchTerm.isEmpty) {
         if (!_showOnlyFavorites) {
           _filteredLigands = _allLigands;
         } else {
           _filteredLigands = _allLigands.where((ligand) => _favoriteLigands.contains(ligand)).toList();
         }
      } else {
          if (_showOnlyFavorites) {
            _filteredLigands = LigandsService().loadLigandsFromSearch(searchTerm, _allLigands)
                .where((ligand) => _favoriteLigands.contains(ligand))
                .toList();
          } else {
            _filteredLigands = LigandsService().loadLigandsFromSearch(searchTerm, _allLigands);
          }
      }
    });
  }

  void _activeFavoriteLigandsList() async {
    await _loadFavoriteLigands();
    setState(() {
      _showOnlyFavorites = !_showOnlyFavorites;
      if (_showOnlyFavorites) {
        if (_searchController.text.isNotEmpty) {
          _filteredLigands = LigandsService().loadLigandsFromSearch(_searchController.text, _allLigands)
              .where((ligand) => _favoriteLigands.contains(ligand))
              .toList();
        } else {
          _filteredLigands = _allLigands.where((ligand) => _favoriteLigands.contains(ligand)).toList();
        }
      } else {
        if (_searchController.text.isNotEmpty) {
          _filteredLigands = LigandsService().loadLigandsFromSearch(_searchController.text, _allLigands);
        } else {
          _filteredLigands = _allLigands;
        }
      }
    });
  }


  Future<void> loadMoleculeScene(String ligand) async {
    try {
      setState(() {
        _isLoading = true;
      });
      
      final cif = await LigandsService().fetchLigand(ligand);
      if (cif != null) {
        final molecule = LigandsService().parseCifData(cif);
        LogService.debug('mounted: $mounted');
        if (!mounted) return;
        await Navigator.pushNamed(context, '/protein_view', arguments: {'molecule': molecule, 'ligand': ligand},);
      } else {
        throw Exception('Failed to parse ligand data. The file may be corrupted');
      }

    } on FrontException catch (e, stackTrace) {
      if (!mounted) return;
      AppSnackBar.showError(context,  e.message);
      LogService.error('FrontException caught: ${e.message}', e, stackTrace);
      
    } finally {
      if (mounted) {
        Future.delayed(Duration(milliseconds: 500), () {
          setState(() {
            _isLoading = false;
          });
        });
      }
    }
  }

  Future<bool> isFavorite(String ligand) async {
    return await FavoriteService().isFavorite(ligand);
  }



  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<ThemeMode>(
      valueListenable: appThemeMode,
      builder: (context, themeMode, _) {
        final isDark = themeMode == ThemeMode.dark;

        return Scaffold(
          appBar: AppBar(
            title: const Text('Home'),
            actions: [
              IconButton(
                icon: Icon(isDark ? Icons.light_mode : Icons.dark_mode),
                tooltip: isDark ? 'Passer en mode clair' : 'Passer en mode sombre',
                onPressed: () {
                  appThemeMode.value =
                      themeMode == ThemeMode.dark ? ThemeMode.light : ThemeMode.dark;
                },
              ),
            ],
          ),
          body: Center(
            child: Padding(
              padding: const EdgeInsets.all(16.0),
              child: _isLoading
                  ? const Center(child: CircularProgressIndicator())
                  : Column(
                      children: [
                        LigandsSearchBar(
                          searchController: _searchController,
                          showOnlyFavorites: _showOnlyFavorites,
                          onSearch: () {
                            searchLigands(_searchController.text);
                          },
                          activeFavoriteLigands: _activeFavoriteLigandsList,
                        ),
                        const SizedBox(height: 16),
                        Expanded(
                          child: LigandsList(
                            ligands: _filteredLigands,
                            onLigandTap: (ligand) async {
                              await loadMoleculeScene(ligand);
                              await _loadFavoriteLigands();
                            },
                            isFavorite: (ligand) => _favoriteLigands.contains(ligand),
                          ),
                        ),
                      ],
                    ),
            ),
          ),
        );
      },
    );
  }
}

