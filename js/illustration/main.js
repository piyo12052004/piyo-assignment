import '../../style/style.css'
import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

// Scene
const scene = new THREE.Scene();

// Camera
const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
camera.position.set(5, 5, 8);

// Renderer
const renderer = new THREE.WebGLRenderer({
    canvas: document.querySelector('#bg'),
});
renderer.setSize(window.innerWidth, window.innerHeight);

// =======================
// TEXTURE
// =======================
const loader = new THREE.TextureLoader();
const woodTexture = loader.load('/model/wood/wood.fbm/Color_A02.jpg');

woodTexture.wrapS = THREE.RepeatWrapping;
woodTexture.wrapT = THREE.RepeatWrapping;
woodTexture.repeat.set(6, 2);

const material = new THREE.MeshStandardMaterial({ map: woodTexture });

// =======================
// SHAPE BAWAH (L SHAPE SESUAI GAMBAR)
// =======================
const shape = new THREE.Shape();

// mulai kiri depan
shape.moveTo(0, 0);

// kanan 3m
shape.lineTo(3, 0);

// naik 0.5m
shape.lineTo(3, 0.5);

// masuk ke kiri (lekukan)
shape.lineTo(2, 0.5);

// diagonal (0.54m kira2)
shape.lineTo(1.5, 1.0);

// kiri sampai ujung (total 2m sisi kiri)
shape.lineTo(0, 1.0);

// tutup
shape.lineTo(0, 0);

// =======================
// EXTRUDE
// =======================
const geometry = new THREE.ExtrudeGeometry(shape, {
    depth: 0.2,
    bevelEnabled: false,
});

const base = new THREE.Mesh(geometry, material);
base.rotation.x = -Math.PI / 2;
scene.add(base);

// =======================
// BALOK ATAS (2m)
// =======================
const topGeo = new THREE.BoxGeometry(2, 0.2, 0.5);
const topMesh = new THREE.Mesh(topGeo, material);

// posisi di atas sisi kiri
topMesh.position.set(1, 0.2, 0.25);
scene.add(topMesh);

// =======================
// LIGHTING
// =======================
scene.add(new THREE.AmbientLight(0xffffff, 0.6));

const light = new THREE.DirectionalLight(0xffffff, 1);
light.position.set(5, 10, 5);
scene.add(light);

// =======================
// GRID & CONTROL
// =======================
scene.add(new THREE.GridHelper(10, 10));

const controls = new OrbitControls(camera, renderer.domElement);

// =======================
// RESPONSIVE
// =======================
window.addEventListener('resize', () => {
    camera.aspect = window.innerWidth / window.innerHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(window.innerWidth, window.innerHeight);
});

// =======================
// ANIMATE
// =======================
function animate() {
    requestAnimationFrame(animate);
    controls.update();
    renderer.render(scene, camera);
}

animate();