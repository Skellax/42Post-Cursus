import 'package:flutter/material.dart';
import 'package:flutter_scene/scene.dart';
import 'dart:math' as math;
import 'package:vector_math/vector_math.dart' as vm;

class TestScene extends StatefulWidget {
  const TestScene({super.key});

  @override
  State<TestScene> createState() => _TestSceneState();
}

class _TestSceneState extends State<TestScene> with SingleTickerProviderStateMixin {
  final Scene scene = Scene();
  bool ready = false;

  // Orbit camera state
  double _yaw = 0.0;      // rotation horizontale
  double _pitch = 0.0;    // rotation verticale
  double _distance = 10.0; // zoom

  // Pour gérer le drag
  double _lastDx = 0.0;
  double _lastDy = 0.0;


  final double _rot_sensitivity = 0.0025; // sensibilité pour le drag
  final double _zoom_sensitivity = 0.0025; // sensibilité pour le zoom

  @override
  void initState() {
    super.initState();

    Scene.initializeStaticResources().then((_) {
      final sphere = Mesh(
        SphereGeometry(radius: 1.5),
        PhysicallyBasedMaterial()
          ..baseColorFactor = vm.Vector4(0.0, 0.0, 1.0, 1.0)
          ..metallicFactor = 0.2
          ..roughnessFactor = 0.8,
      );

      final node = Node(mesh: sphere);
      node.position = vm.Vector3(0, 0, 0);

      scene.add(node);

      scene.directionalLight = DirectionalLight(
        direction: vm.Vector3(1.0, -2.0, 1.0),
        intensity: 5.0,
        castsShadow: true,
      );

      // Visible background behind geometry: light gradient instead of black.
      scene.skybox = Skybox(
        GradientSkySource(
          zenithColor: vm.Vector3(0.95, 0.95, 0.95),
          horizonColor: vm.Vector3(0.98, 0.98, 0.98),
          groundColor: vm.Vector3(0.90, 0.90, 0.90),
          sunColor: vm.Vector3.zero(),
        ),
      );

      if (mounted) setState(() => ready = true);
    });
  }

  @override
  Widget build(BuildContext context) {
    if (!ready) return const SizedBox.expand();

    // Calcul de la position de la caméra
    final camX = _distance * math.cos(_yaw) * math.cos(_pitch);
    final camY = _distance * math.sin(_pitch);
    final camZ = _distance * math.sin(_yaw) * math.cos(_pitch);
    final up = (_pitch > 1.2 || _pitch < -1.2) ? vm.Vector3(0, 0, 1) : vm.Vector3(0, 0, -1);

    return GestureDetector(
      onScaleStart: (details) => {
        _lastDx = details.localFocalPoint.dx,
        _lastDy = details.localFocalPoint.dy,
      },
      onScaleUpdate: (details) {
        final dx = details.localFocalPoint.dx;
        final dy = details.localFocalPoint.dy;

        final deltaX = dx - _lastDx;
        final deltaY = dy - _lastDy;

        

        _lastDx = dx;
        _lastDy = dy;

        setState(() {
          _yaw += deltaX * _rot_sensitivity;
          _pitch += deltaY * _rot_sensitivity;
          _pitch = _pitch.clamp(-math.pi / 2, math.pi / 2);

          _distance /= details.scale * _zoom_sensitivity; // zoom
          _distance = _distance.clamp(10.0, 40.0);
        });
      },

      child: SceneView(
        scene,
       
        camera: PerspectiveCamera(
          position: vm.Vector3(camX, camY, camZ),
          target: vm.Vector3(0, 0, 0),
          up: up,
          fovFar: 100.0,
          fovNear: 0.05,
        ),
      ),
    );
  }
}
