import 'package:flutter/material.dart';
import 'package:screenshot/screenshot.dart';

class ShareButton  extends StatefulWidget {
  final ScreenshotController screenshotController;
  final Future<void> Function() onPressed;

  const ShareButton({super.key, required this.screenshotController, required this.onPressed});

  @override
  State<ShareButton> createState() => _ShareButtonState();
}

class _ShareButtonState extends State<ShareButton> {
  @override
  Widget build(BuildContext context) {
    return Material(
      color: Colors.white.withValues(alpha: 0.4),
      borderRadius: BorderRadius.circular(12),
      child: InkWell(
        borderRadius: BorderRadius.circular(12),
        onTap: widget.onPressed,
        child: Padding(
          padding: const EdgeInsets.all(8.0),
          child: Icon(
            Icons.share,
            color: Colors.black,
          ),
        ),
      ),
    );
  }
}