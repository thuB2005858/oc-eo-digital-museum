import * as THREE from 'three';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { DRACOLoader } from 'three/addons/loaders/DRACOLoader.js';

console.log('ARTIFACT VIEWER ĐÃ ĐƯỢC TẢI!');

const container = document.getElementById('artifact-3d-viewer');

if (container) {
    // Đảm bảo khung chứa luôn có chiều cao chuẩn kể cả khi CSS load chậm
    if (container.clientHeight < 100) {
        container.style.height = '600px';
    }

    const initialWidth = container.clientWidth || 800;
    const initialHeight = container.clientHeight || 600;

    // 1. Khởi tạo không gian 3D
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xe9dfcc);

    // 2. Camera
    const camera = new THREE.PerspectiveCamera(
        40,
        initialWidth / initialHeight,
        0.01,
        1000
    );

    // 3. Renderer
    const renderer = new THREE.WebGLRenderer({
        antialias: true
    });

    renderer.setSize(initialWidth, initialHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;

    container.innerHTML = '';
    container.appendChild(renderer.domElement);

    // 4. Ánh sáng
    scene.add(new THREE.AmbientLight(0xffffff, 2.5));

    const light = new THREE.DirectionalLight(0xffffff, 3);
    light.position.set(5, 10, 7);
    scene.add(light);

    const secondLight = new THREE.DirectionalLight(0xffffff, 1.5);
    secondLight.position.set(-5, 3, -5);
    scene.add(secondLight);

    // 5. Điều khiển chuột
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.enableZoom = true;
    controls.enablePan = false;

    // Hàm cập nhật camera & kích thước khung
    let currentRadius = 2;
    let currentCenter = new THREE.Vector3(0, 0, 0);

    function fitCameraToModel() {
        const width = container.clientWidth;
        const height = container.clientHeight;
        if (!width || !height) return;

        camera.aspect = width / height;
        renderer.setSize(width, height);

        const verticalFov = THREE.MathUtils.degToRad(camera.fov);
        const horizontalFov = 2 * Math.atan(
            Math.tan(verticalFov / 2) * camera.aspect
        );

        const limitingFov = Math.min(verticalFov, horizontalFov);
        const distance = (currentRadius / Math.sin(limitingFov / 2)) * 0.85;

        camera.position.set(
            currentCenter.x,
            currentCenter.y + currentRadius * 0.15,
            currentCenter.z + distance
        );

        camera.near = 0.01;
        camera.far = 1000;
        camera.updateProjectionMatrix();

        controls.target.copy(currentCenter);
        controls.minDistance = currentRadius * 0.5;
        controls.maxDistance = currentRadius * 8;
        controls.update();
    }

    // 6. Cấu hình DRACOLoader và tải mô hình
    const dracoLoader = new DRACOLoader();
    dracoLoader.setDecoderPath('https://unpkg.com/three@0.160.0/examples/jsm/libs/draco/');

    const loader = new GLTFLoader();
    loader.setDRACOLoader(dracoLoader);

    loader.load(
        container.dataset.model,

        (gltf) => {
            console.log('ĐÃ TẢI GLB THÀNH CÔNG!');

            const model = gltf.scene;
            model.updateMatrixWorld(true);

            // Tính kích thước ban đầu
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());

            const maxDimension = Math.max(size.x, size.y, size.z);

            if (!Number.isFinite(maxDimension) || maxDimension <= 0) {
                console.error('Kích thước mô hình không hợp lệ!');
                return;
            }

            // Chuẩn hóa kích thước mô hình
            const targetSize = 4;
            const scale = targetSize / maxDimension;
            model.scale.setScalar(scale);

            // Căn mô hình về giữa
            model.position.set(
                -center.x * scale,
                -center.y * scale,
                -center.z * scale
            );

            model.updateMatrixWorld(true);
            scene.add(model);

            // Tính bounding sphere sau khi phóng
            const newBox = new THREE.Box3().setFromObject(model);
            currentCenter = newBox.getCenter(new THREE.Vector3());

            const sphere = new THREE.Sphere();
            newBox.getBoundingSphere(sphere);
            currentRadius = Math.max(sphere.radius, 0.1);

            fitCameraToModel();

            console.log('ĐÃ PHÓNG LỚN VÀ CĂN CHỈNH CAMERA!');
        },

        (progress) => {
            if (progress.total > 0) {
                console.log(
                    'Đang tải:',
                    ((progress.loaded / progress.total) * 100).toFixed(0) + '%'
                );
            }
        },

        (error) => {
            console.error('LỖI TẢI MÔ HÌNH:', error);
            container.innerHTML =
                '<p style="padding:20px;text-align:center;">Không thể tải mô hình 3D.</p>';
        }
    );

    // 7. Hiển thị liên tục
    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        renderer.render(scene, camera);
    }

    animate();

    // 8. Tự động cập nhật kích thước khi khung chứa hoặc cửa sổ thay đổi
    const resizeObserver = new ResizeObserver(() => {
        const width = container.clientWidth;
        const height = container.clientHeight;
        if (!width || !height) return;

        camera.aspect = width / height;
        camera.updateProjectionMatrix();
        renderer.setSize(width, height);
    });

    resizeObserver.observe(container);
}