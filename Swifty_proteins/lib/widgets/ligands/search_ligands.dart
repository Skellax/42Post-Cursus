import 'package:flutter/material.dart';


class LigandsSearchBar extends StatelessWidget {
  final SearchController searchController;
  final bool showOnlyFavorites;
  final VoidCallback onSearch;
  final VoidCallback activeFavoriteLigands;
  


  const LigandsSearchBar({
    super.key,
    required this.searchController,
    required this.showOnlyFavorites,
    required this.onSearch,
    required this.activeFavoriteLigands,
  });

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.all(8.0),
      child: Row(
        children: [
          Expanded(
            child: SearchAnchor(
              builder: (BuildContext context, SearchController controller) {
                return SearchBar(
                  controller: searchController,
                  hintText: 'Search ligands',
                  onChanged: (value) {
                    onSearch();
                  },
                  leading: const Icon(Icons.search),
                );
              },
              suggestionsBuilder: (BuildContext context, SearchController controller) {
                return [];
              },
            ),
          ),
          SizedBox(width: 8),
          ElevatedButton(
            onPressed: () {
              // Implement the logic to show only favorite ligands
              activeFavoriteLigands();
            },
            child: Icon(Icons.star, color: showOnlyFavorites ? Colors.yellow.shade700 : null),
          ),
        ],
      ),
    );
  }
}