import 'package:flutter/material.dart';

class TranslateButton extends StatefulWidget {
  final bool _isTranslate;
  final VoidCallback _onPressed;

  const TranslateButton({super.key, required this._isTranslate, required this._onPressed});

  @override
  State<TranslateButton> createState() => _TranslateButtonState();
}

class _TranslateButtonState extends State<TranslateButton> {
  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.white.withValues(alpha: 0.4),
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        borderRadius: BorderRadius.circular(12),
        onTap: widget._onPressed,
        child: Padding(
          padding: const EdgeInsets.all(8.0),
          child: Icon(
            widget._isTranslate ? Icons.pause : Icons.open_with,
            color: Colors.black,
          ),
        ),
      ),
    );
  }
}