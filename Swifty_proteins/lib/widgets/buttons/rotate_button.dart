import 'package:flutter/material.dart';

class RotateButton extends StatefulWidget {
  final bool _isRotate;
  final VoidCallback _onPressed;

  const RotateButton({super.key, required this._isRotate, required this._onPressed});

  @override
  State<RotateButton> createState() => _RotateButtonState();
}

class _RotateButtonState extends State<RotateButton> {
  @override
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
            widget._isRotate ? Icons.pause : Icons.autorenew,
            color: Colors.black,
          ),
        ),
      ),
    );
  }
}