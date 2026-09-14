import 'package:shared_preferences/shared_preferences.dart';


class FavoriteService {
  static const String _favoritesKey = 'favorites';

  Future<SharedPreferences> get _prefs async => await SharedPreferences.getInstance();

  Future<Set<String>> getFavorites() async {
    final prefs = await _prefs;
    return prefs.getStringList(_favoritesKey)?.toSet() ?? {};
  }

  Future<bool> isFavorite(String ligand) async {
    final favorites = await getFavorites();
    return favorites.contains(ligand);
  }

  Future<void> addFavorite(String ligand) async {
    final prefs = await _prefs;
    final favorites = await getFavorites();
    favorites.add(ligand);
    await prefs.setStringList(_favoritesKey, favorites.toList());
  }

  Future<void> removeFavorite(String ligand) async {
    final prefs = await _prefs;
    final favorites = await getFavorites();
    favorites.remove(ligand);
    await prefs.setStringList(_favoritesKey, favorites.toList());
  }
}