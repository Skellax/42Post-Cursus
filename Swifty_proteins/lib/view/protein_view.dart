import 'dart:io';
import 'dart:math' as math;

import 'package:flutter/material.dart';
import 'package:flutter_scene/scene.dart';
import 'package:path_provider/path_provider.dart';
import 'package:screenshot/screenshot.dart';
import 'package:share_plus/share_plus.dart';
import 'package:vector_math/vector_math.dart' as vm;

import 'package:swifty_proteins/helpers/app_snack_bar.dart';
import 'package:swifty_proteins/models/molecule.dart';
import 'package:swifty_proteins/services/cpk_services.dart';
import 'package:swifty_proteins/services/favorite_service.dart';
import 'package:swifty_proteins/services/render_molecule.dart';
import 'package:swifty_proteins/theme/app_theme.dart';
import 'package:swifty_proteins/utils/atom_name.dart';
import 'package:swifty_proteins/widgets/buttons/add_favorite.dart';
import 'package:swifty_proteins/widgets/buttons/exit_button.dart';
import 'package:swifty_proteins/widgets/buttons/rotate_button.dart';
import 'package:swifty_proteins/widgets/buttons/share_button.dart';
import 'package:swifty_proteins/widgets/buttons/translate_button.dart';

class ProteinView extends StatefulWidget {
  final Molecule molecule;
  final String ligand;

  const ProteinView({super.key, required this.molecule, required this.ligand});

  @override
  State<ProteinView> createState() => _ProteinViewState();
}

class _ProteinViewState extends State<ProteinView> {
  Scene? _scene;
  String? _selectedAtomInfo;

  final ScreenshotController _screenshotController = ScreenshotController();

  double _yaw = 0.0;
  double _pitch = 0.0;
  double _distance = 40.0;

  final vm.Vector3 _target = vm.Vector3.zero();

  bool _isLoading = true;
  bool _isRotate = true;
  bool _isTranslate = false;
  bool _isFavorite = false;

  void _applySceneTheme() {
    final scene = _scene;
    if (scene == null) {
      return;
    }

    final isDark = appThemeMode.value == ThemeMode.dark;

    scene.directionalLight = DirectionalLight(
      direction: vm.Vector3(1.0, -2.0, 1.0),
      intensity: isDark ? 3.5 : 5.0,
      castsShadow: true,
    );

    scene.skybox = Skybox(
      GradientSkySource(
        zenithColor: isDark
            ? vm.Vector3(0.08, 0.10, 0.16)
            : vm.Vector3(0.90, 0.90, 0.90),
        horizonColor: isDark
            ? vm.Vector3(0.12, 0.15, 0.22)
            : vm.Vector3(0.80, 0.80, 0.80),
        groundColor: isDark
            ? vm.Vector3(0.03, 0.04, 0.08)
            : vm.Vector3(0.90, 0.90, 0.90),
        sunColor: vm.Vector3.zero(),
      ),
    );
  }

  @override
  void initState() {
    super.initState();
    _initialFavorite();

    Scene.initializeStaticResources().then((_) {
      final scene = Scene();
      _scene = scene;
      _applySceneTheme();

      final renderService = RenderMoleculeService(scene);
      renderService.createMoleculeVisual(widget.molecule);

      Future.delayed(const Duration(milliseconds: 500), () {
        if (!mounted) return;
        setState(() {
          _isLoading = false;
        });
      });
    });
  }

  Future<void> _initialFavorite() async {
    final favoriteService = FavoriteService();
    _isFavorite = await favoriteService.isFavorite(widget.ligand);
  }

  void _switchRotation() {
    setState(() {
      _isRotate = !_isRotate;
      _isTranslate = false;
    });
  }

  void _switchTranslation() {
    setState(() {
      _isTranslate = !_isTranslate;
      _isRotate = false;
    });
  }

  void _exitView() {
    Navigator.pushNamed(context, '/home');
  }

  Future<void> _toggleFavorite() async {
    final favoriteService = FavoriteService();
    if (_isFavorite) {
      await favoriteService.removeFavorite(widget.ligand);
      if (mounted) {
        AppSnackBar.showSuccess(context, 'Removed from favorites.');
      }
    } else {
      await favoriteService.addFavorite(widget.ligand);
      if (mounted) {
        AppSnackBar.showSuccess(context, 'Added to favorites.');
      }
    }

    setState(() {
      _isFavorite = !_isFavorite;
    });
  }

  Future<void> _captureAndShare() async {
    try {
      final image = await _screenshotController.capture();
      if (image == null) {
        return;
      }

      final fileName = 'screenshot_${DateTime.now().millisecondsSinceEpoch}.png';
      final directory = await getTemporaryDirectory();
      final filePath = '${directory.path}/$fileName';
      final file = File(filePath);
      await file.writeAsBytes(image);

      final params = ShareParams(
        files: [XFile.fromData(image, name: fileName, mimeType: 'image/png')],
        text: 'Capture d\'écran de la molécule.',
      );

      await SharePlus.instance.share(params);
      if (!mounted) return;
      AppSnackBar.showSuccess(context, 'Screenshot captured and ready to share.');
    } catch (e) {
      if (!mounted) return;
      AppSnackBar.showError(context, 'Failed to capture and share screenshot: $e');
    }
  }

  @override
  Widget build(BuildContext context) {
    return ValueListenableBuilder<ThemeMode>(
      valueListenable: appThemeMode,
      builder: (context, themeMode, _) {
        final scene = _scene;
        if (scene != null) {
          _applySceneTheme();
        }

        final camera = PerspectiveCamera(
          position: vm.Vector3(
            _target.x + _distance * math.cos(_yaw) * math.cos(_pitch),
            _target.y + _distance * math.sin(_pitch),
            _target.z + _distance * math.sin(_yaw) * math.cos(_pitch),
          ),
          target: _target,
          up: vm.Vector3(0, 0, 1),
        );

        return Scaffold(
          appBar: AppBar(
            title: const Text('Visualisation de la molécule'),
          ),
          body: SafeArea(
            child: Stack(
              children: [
                Positioned.fill(
                  child: _isLoading
                      ? const Center(child: CircularProgressIndicator())
                      : LayoutBuilder(
                          builder: (context, constraints) {
                            final viewSize = Size(
                              constraints.maxWidth,
                              constraints.maxHeight,
                            );

                            return GestureDetector(
                              onScaleUpdate: (ScaleUpdateDetails details) {
                                setState(() {
                                  final isMultiouch =
                                      details.scale != 1.0 || details.rotation != 0.0;

                                  if (isMultiouch) {
                                    if (details.scale != 1.0) {
                                      final scaleFactor =
                                          1.0 + (details.scale - 1.0) * 0.1;
                                      _distance /= scaleFactor;
                                      _distance = _distance.clamp(5.0, 100.0);
                                    }

                                    final moveSpeed = 0.05 * (_distance / 40.0);
                                    _target.x -= details.focalPointDelta.dx *
                                        moveSpeed *
                                        math.sin(_yaw);
                                    _target.y +=
                                        details.focalPointDelta.dy * moveSpeed;
                                    _target.z -= details.focalPointDelta.dx *
                                        moveSpeed *
                                        math.cos(_yaw);
                                  } else {
                                    if (_isRotate) {
                                      final rotationSpeed = 0.05 * (_distance / 40.0);
                                      _yaw += details.focalPointDelta.dx * rotationSpeed;
                                      _pitch += details.focalPointDelta.dy * rotationSpeed;
                                      _pitch = _pitch.clamp(-math.pi / 2, math.pi / 2);
                                    } else if (_isTranslate) {
                                      final moveSpeed = 0.15 * (_distance / 40.0);
                                      _target.x -= details.focalPointDelta.dx *
                                          moveSpeed *
                                          math.sin(_yaw);
                                      _target.y +=
                                          details.focalPointDelta.dy * moveSpeed;
                                      _target.z -= details.focalPointDelta.dx *
                                          moveSpeed *
                                          math.cos(_yaw);
                                    }
                                  }
                                });
                              },
                              onTapDown: (TapDownDetails details) {
                                final scene = _scene;
                                if (scene == null) {
                                  return;
                                }

                                final ray = camera.screenPointToRay(
                                  details.localPosition,
                                  viewSize,
                                );
                                final hit = scene.raycast(ray);
                                if (hit == null) {
                                  setState(() {
                                    _selectedAtomInfo = null;
                                  });
                                  return;
                                }

                                final nodeName = hit.node.name;
                                if (!nodeName.startsWith('bond_')) {
                                  setState(() {
                                    _selectedAtomInfo = nodeName.replaceFirst('element_', '');
                                  });
                                } else {
                                  setState(() {
                                    _selectedAtomInfo = null;
                                  });
                                }
                              },
                              child: scene == null
                                  ? const Center(child: CircularProgressIndicator())
                                  : Screenshot(
                                      controller: _screenshotController,
                                      child: SceneView(
                                        scene,
                                        camera: camera,
                                      ),
                                    ),
                            );
                          },
                        ),
                ),
                Positioned(
                  top: 20,
                  right: 20,
                  child: Row(
                    children: [
                      ExitButton(onPressed: _exitView),
                      const SizedBox(width: 8),
                      RotateButton(isRotate: _isRotate, onPressed: _switchRotation),
                      const SizedBox(width: 8),
                      TranslateButton(
                        isTranslate: _isTranslate,
                        onPressed: _switchTranslation,
                      ),
                      const SizedBox(width: 8),
                      ShareButton(
                        screenshotController: _screenshotController,
                        onPressed: _captureAndShare,
                      ),
                      const SizedBox(width: 8),
                      AddFavoriteButton(
                        isFavorite: _isFavorite,
                        onFavoriteChanged: _toggleFavorite,
                      ),
                    ],
                  ),
                ),
                if (_selectedAtomInfo != null)
                  Positioned(
                    bottom: 20,
                    left: 20,
                    right: 20,
                    child: Container(
                      constraints: const BoxConstraints(maxWidth: 400),
                      padding: const EdgeInsets.all(12),
                      decoration: BoxDecoration(
                        color: Colors.white.withValues(alpha: 0.6),
                        borderRadius: BorderRadius.circular(8),
                        boxShadow: [
                          BoxShadow(
                            color: Colors.black.withValues(alpha: 0.4),
                            blurRadius: 18,
                            offset: const Offset(0, 4),
                          ),
                        ],
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 24,
                            height: 24,
                            decoration: BoxDecoration(
                              color: Color.fromRGBO(
                                (cpkColor(_selectedAtomInfo!).x * 255).toInt(),
                                (cpkColor(_selectedAtomInfo!).y * 255).toInt(),
                                (cpkColor(_selectedAtomInfo!).z * 255).toInt(),
                                1.0,
                              ),
                              shape: BoxShape.circle,
                              border: Border.all(color: Colors.white, width: 1.5),
                            ),
                            child: Center(
                              child: Text(
                                _selectedAtomInfo!,
                                style:  TextStyle(
                                  color: (cpkColor(_selectedAtomInfo!).x * 255 + cpkColor(_selectedAtomInfo!).y * 255 + cpkColor(_selectedAtomInfo!).z * 255 > 382.5) ? Colors.black : Colors.white,
                                  fontWeight: FontWeight.bold,
                                  fontSize: 12,
                                ),
                              ),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Text(
                            'Element sélectionné: ${nameAtome(_selectedAtomInfo!)}',
                            style: const TextStyle(
                              fontSize: 14,
                              fontWeight: FontWeight.w500,
                              color:  Colors.white,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
              ],
            ),
          ),
        );
      },
    );
  }
}
