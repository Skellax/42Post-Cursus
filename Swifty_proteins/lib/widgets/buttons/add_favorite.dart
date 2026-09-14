import 'package:flutter/material.dart';

class AddFavoriteButton extends StatefulWidget {
  final bool isFavorite;
  final  Future<void> Function() onFavoriteChanged;
  const AddFavoriteButton({super.key, required this.isFavorite, required this.onFavoriteChanged});

  @override
  State<AddFavoriteButton> createState() => _AddFavoriteButtonState();
}

class _AddFavoriteButtonState extends State<AddFavoriteButton> {
  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.white.withValues(alpha: 0.4),
      borderRadius: BorderRadius.circular(12.0),
      child: InkWell(
        borderRadius: BorderRadius.circular(12.0),
        onTap: widget.onFavoriteChanged,
        child: Padding(
          padding: const EdgeInsets.all(8.0),
          child: Icon(
            widget.isFavorite ? Icons.star : Icons.star_border,
            color: widget.isFavorite ? Colors.yellow.shade700 : Colors.grey.withValues(alpha: 0.8),
          ),
        ),
      ),
    );
  }
}