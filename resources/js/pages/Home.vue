<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import * as THREE from 'three';
import { OBJLoader } from 'three/examples/jsm/loaders/OBJLoader.js';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Register ScrollTrigger plugin
gsap.registerPlugin(ScrollTrigger);

const loadingProgress = ref(0);
const isLoading = ref(true);

let sceneInstance: Scene | null = null;

class Scene {
    views: { bottom: number; height: number; camera?: THREE.PerspectiveCamera }[];
    renderer: THREE.WebGLRenderer;
    scene: THREE.Scene;
    light: THREE.PointLight;
    softLight: THREE.AmbientLight;
    modelGroup: THREE.Group;
    w: number = window.innerWidth;
    h: number = window.innerHeight;

    constructor(model: THREE.Group, canvasElement: HTMLCanvasElement) {
        this.views = [
            { bottom: 0, height: 1 },
            { bottom: 0, height: 0 }
        ];

        this.renderer = new THREE.WebGLRenderer({
            canvas: canvasElement,
            antialias: true,
            alpha: true
        });

        this.renderer.setSize(this.w, this.h);
        this.renderer.shadowMap.enabled = true;
        this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

        this.scene = new THREE.Scene();

        for (let ii = 0; ii < this.views.length; ++ii) {
            const view = this.views[ii];
            const camera = new THREE.PerspectiveCamera(45, this.w / this.h, 1, 2000);
            camera.position.fromArray([0, 0, 180]);
            camera.layers.disableAll();
            camera.layers.enable(ii);
            view.camera = camera;
            camera.lookAt(new THREE.Vector3(0, 5, 0));
        }

        // Light
        this.light = new THREE.PointLight(0xffffff, 2);
        this.light.position.set(70, -20, 150);
        this.scene.add(this.light);

        this.softLight = new THREE.AmbientLight(0xffffff, 2.5);
        this.scene.add(this.softLight);

        // Model & Line Edges
        this.modelGroup = new THREE.Group();

        // Safe check for geometry inside child mesh
        let geometry: THREE.BufferGeometry | null = null;
        model.traverse((child) => {
            if (child instanceof THREE.Mesh && child.geometry) {
                geometry = child.geometry;
            }
        });

        if (geometry) {
            const edges = new THREE.EdgesGeometry(geometry);
            const line = new THREE.LineSegments(edges);
            line.material.depthTest = false;
            line.material.opacity = 0.4;
            line.material.transparent = true;
            line.position.set(0.5, 0.2, -1);

            model.layers.set(0);
            line.layers.set(1);

            this.modelGroup.add(model);
            this.modelGroup.add(line);
        } else {
            model.layers.set(0);
            this.modelGroup.add(model);
        }

        this.scene.add(this.modelGroup);
        this.onResize();
    }

    render = () => {
        for (let ii = 0; ii < this.views.length; ++ii) {
            const view = this.views[ii];
            const camera = view.camera;
            if (!camera) continue;

            const bottom = Math.floor(this.h * view.bottom);
            const height = Math.floor(this.h * view.height);

            this.renderer.setViewport(0, 0, this.w, this.h);
            this.renderer.setScissor(0, bottom, this.w, height);
            this.renderer.setScissorTest(true);

            camera.aspect = this.w / this.h;
            camera.updateProjectionMatrix();
            this.renderer.render(this.scene, camera);
        }
    };

    onResize = () => {
        this.w = window.innerWidth;
        this.h = window.innerHeight;

        for (let ii = 0; ii < this.views.length; ++ii) {
            const view = this.views[ii];
            const camera = view.camera;
            if (!camera) continue;

            camera.aspect = this.w / this.h;
            const camZ = (window.screen.width - this.w) / 3;
            camera.position.z = camZ < 180 ? 180 : camZ;
            camera.updateProjectionMatrix();
        }

        this.renderer.setSize(this.w, this.h);
        this.render();
    };

    destroy = () => {
        this.renderer.dispose();
        this.scene.clear();
    };
}

onMounted(() => {
    const canvas = document.getElementById('three-canvas') as HTMLCanvasElement;
    if (!canvas) return;

    // Initialize SVG paths for drawing animation
    const paths = {
        length: document.getElementById('line-length') as SVGPathElement | null,
        wingspan: document.getElementById('line-wingspan') as SVGPathElement | null,
        circle: document.getElementById('circle-phalange') as SVGCircleElement | null,
    };

    // Helper to setup SVG path lengths
    const setupPath = (el: SVGGeometryElement | null) => {
        if (!el) return 0;
        const length = el.getTotalLength();
        el.style.strokeDasharray = `${length}`;
        el.style.strokeDashoffset = `${length}`;
        return length;
    };

    const lenLength = setupPath(paths.length);
    const lenWingspan = setupPath(paths.wingspan);
    const lenCircle = setupPath(paths.circle);

    const manager = new THREE.LoadingManager(
        // Loaded
        () => {
            isLoading.value = false;
        },
        // Progress
        (item, loaded, total) => {
            loadingProgress.value = Math.round((loaded / total) * 100);
        }
    );

    const loader = new OBJLoader(manager);
    loader.load(
        'https://assets.codepen.io/557388/1405+Plane_1.obj',
        (obj) => {
            obj.traverse((child) => {
                if (child instanceof THREE.Mesh) {
                    child.material = new THREE.MeshPhongMaterial({
                        color: 0x1a1a1a,
                        specular: 0x666666,
                        shininess: 15,
                        flatShading: true
                    });
                }
            });

            setupAnimation(obj, canvas, paths, { lenLength, lenWingspan, lenCircle });
        },
        undefined,
        (error) => {
            console.error('An error happened while loading the 3D model:', error);
        }
    );

    const resizeHandler = () => {
        if (sceneInstance) sceneInstance.onResize();
    };
    window.addEventListener('resize', resizeHandler);

    onUnmounted(() => {
        window.removeEventListener('resize', resizeHandler);
        ScrollTrigger.getAll().forEach(trigger => trigger.kill());
        if (sceneInstance) {
            sceneInstance.destroy();
        }
    });
});

function setupAnimation(
    model: THREE.Group,
    canvas: HTMLCanvasElement,
    paths: { length: SVGPathElement | null; wingspan: SVGPathElement | null; circle: SVGCircleElement | null },
    lengths: { lenLength: number; lenWingspan: number; lenCircle: number }
) {
    sceneInstance = new Scene(model, canvas);
    const plane = sceneInstance.modelGroup;

    gsap.fromTo(canvas, { x: "50%", autoAlpha: 0 }, { duration: 1, x: "0%", autoAlpha: 1 });
    gsap.to('.scroll-cta', { opacity: 1, duration: 1 });
    gsap.set('.blueprint-svg', { autoAlpha: 1 });

    const tau = Math.PI * 2;
    gsap.set(plane.rotation, { y: tau * -0.25 });
    gsap.set(plane.position, { x: 80, y: -32, z: -60 });

    sceneInstance.render();

    const sectionDuration = 1;

    // View Transitions
    gsap.fromTo(sceneInstance.views[1],
        { height: 1, bottom: 0 },
        {
            height: 0, bottom: 1,
            ease: 'none',
            scrollTrigger: {
                trigger: ".blueprint",
                scrub: true,
                start: "bottom bottom",
                end: "bottom top",
                onUpdate: () => sceneInstance?.render()
            }
        });

    gsap.fromTo(sceneInstance.views[1],
        { height: 0, bottom: 0 },
        {
            height: 1, bottom: 0,
            ease: 'none',
            scrollTrigger: {
                trigger: ".blueprint",
                scrub: true,
                start: "top bottom",
                end: "top top",
                onUpdate: () => sceneInstance?.render()
            }
        });

    // Parallax Section
    gsap.to('.ground', {
        y: "30%",
        scrollTrigger: {
            trigger: ".ground-container",
            scrub: true,
            start: "top bottom",
            end: "bottom top"
        }
    });

    gsap.from('.clouds', {
        y: "25%",
        scrollTrigger: {
            trigger: ".ground-container",
            scrub: true,
            start: "top bottom",
            end: "bottom top"
        }
    });

    // Draw SVG Measurements simulating drawSVG plugin
    if (paths.length) {
        gsap.to(paths.length, {
            strokeDashoffset: 0,
            scrollTrigger: {
                trigger: ".length",
                scrub: true,
                start: "top bottom",
                end: "top top"
            }
        });
        gsap.to(paths.length, {
            opacity: 0,
            scrollTrigger: {
                trigger: ".length",
                scrub: true,
                start: "top top",
                end: "bottom top"
            }
        });
    }

    if (paths.wingspan) {
        gsap.to(paths.wingspan, {
            strokeDashoffset: 0,
            scrollTrigger: {
                trigger: ".wingspan",
                scrub: true,
                start: "top 25%",
                end: "bottom 50%"
            }
        });
        gsap.to(paths.wingspan, {
            opacity: 0,
            scrollTrigger: {
                trigger: ".wingspan",
                scrub: true,
                start: "top top",
                end: "bottom top"
            }
        });
    }

    if (paths.circle) {
        gsap.to(paths.circle, {
            strokeDashoffset: 0,
            scrollTrigger: {
                trigger: ".phalange",
                scrub: true,
                start: "top 50%",
                end: "bottom 100%"
            }
        });
        gsap.to(paths.circle, {
            opacity: 0,
            scrollTrigger: {
                trigger: ".phalange",
                scrub: true,
                start: "top top",
                end: "bottom top"
            }
        });
    }

    // Main 3D Plane Fly-through Timeline
    const tl = gsap.timeline({
        onUpdate: () => sceneInstance?.render(),
        scrollTrigger: {
            trigger: ".content",
            scrub: true,
            start: "top top",
            end: "bottom bottom"
        },
        defaults: { duration: sectionDuration, ease: 'power2.inOut' }
    });

    let delay = 0;

    tl.to('.scroll-cta', { duration: 0.25, opacity: 0 }, delay);
    tl.to(plane.position, { x: -10, ease: 'power1.in' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * .25, y: 0, z: -tau * 0.05, ease: 'power1.inOut' }, delay);
    tl.to(plane.position, { x: -40, y: 0, z: -60, ease: 'power1.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * .25, y: 0, z: tau * 0.05, ease: 'power3.inOut' }, delay);
    tl.to(plane.position, {x: 40, y: 0, z: -60, ease: 'power2.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * .2, y: 0, z: -tau * 0.1, ease: 'power3.inOut' }, delay);
    tl.to(plane.position, { x: -40, y: 0, z: -30, ease: 'power2.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: 0, z: 0, y: tau * .25 }, delay);
    tl.to(plane.position, { x: 0, y: -10, z: 50 }, delay);

    delay += sectionDuration;
    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * 0.25, y: tau * .5, z: 0, ease: 'power4.inOut' }, delay);
    tl.to(plane.position, { z: 30, ease: 'power4.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * 0.25, y: tau * .5, z: 0, ease: 'power4.inOut' }, delay);
    tl.to(plane.position, { z: 60, x: 30, ease: 'power4.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * 0.35, y: tau * .75, z: tau * 0.6, ease: 'power4.inOut' }, delay);
    tl.to(plane.position, { z: 100, x: 20, y: 0, ease: 'power4.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { x: tau * 0.15, y: tau * .85, z: -tau * 0, ease: 'power1.in' }, delay);
    tl.to(plane.position, { z: -150, x: 0, y: 0, ease: 'power1.inOut' }, delay);

    delay += sectionDuration;

    tl.to(plane.rotation, { duration: sectionDuration, x: -tau * 0.05, y: tau, z: -tau * 0.1, ease: 'none' }, delay);
    tl.to(plane.position, { duration: sectionDuration, x: 0, y: 30, z: 320, ease: 'power1.in' }, delay);

    tl.to(sceneInstance.light.position, { duration: sectionDuration, x: 0, y: 0, z: 0 }, delay);
}
</script>

<template>
    <Head title="Start Your Habit Flight" />

    <div class="main-container bg-[#D0CBC7] text-zinc-900 transition-colors">
        <!-- Canvas for Three.js rendering -->
        <canvas id="three-canvas"></canvas>

        <!-- Dynamic Loader -->
        <div v-if="isLoading" class="loading-screen">
            <div class="loader-content">
                <span class="loader-percent font-mono">{{ loadingProgress }}%</span>
                <span class="loader-text uppercase tracking-widest text-[10px] text-zinc-500 mt-2">Preparing Aircraft...</span>
            </div>
        </div>

        <div class="content">
            <!-- Section 1: Intro / Takeoff -->
            <section class="section first-section flex flex-col justify-between">
                <div class="header-logo pt-8 flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-widest text-zinc-800">HabitTracker</span>
                    <Link
                        v-if="$page.props.auth?.user"
                        href="/dashboard"
                        class="text-xs uppercase tracking-wider underline underline-offset-4 hover:text-black transition"
                    >
                        Go to Dashboard
                    </Link>
                    <Link
                        v-else
                        href="/login"
                        class="text-xs uppercase tracking-wider underline underline-offset-4 hover:text-black transition"
                    >
                        Sign In
                    </Link>
                </div>
                
                <div class="max-w-xl space-y-4">
                    <h1 class="text-4xl md:text-6xl font-light tracking-tight text-zinc-950 font-serif leading-none">
                        Takeoff is the Hardest Part.
                    </h1>
                    <p class="text-xs md:text-sm text-zinc-700 max-w-md leading-relaxed font-serif italic">
                        Building new habits is like launching an aircraft. It takes maximum energy and focus to leave the ground. Once you gain altitude, momentum takes over.
                    </p>
                </div>

                <div class="scroll-cta py-8">
                    <span class="arrow-down"></span>
                    <span class="text-[9px] uppercase tracking-widest text-zinc-500 ml-3">Scroll to start takeoff</span>
                </div>
            </section>

            <!-- Section 2: Blueprint Specifications -->
            <div class="blueprint">
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="blueprint-svg w-full h-full">
                    <!-- Standard lines designed to look like draft/schematics -->
                    <path id="line-length" d="M 50 5 L 50 95" stroke="rgba(255,255,255,0.4)" stroke-width="0.3" fill="none" />
                    <path id="line-wingspan" d="M 5 50 L 95 50" stroke="rgba(255,255,255,0.4)" stroke-width="0.3" fill="none" />
                    <circle id="circle-phalange" cx="50" cy="50" r="15" stroke="rgba(255,255,255,0.3)" stroke-width="0.3" fill="none" />
                </svg>

                <section class="section blueprint-content length flex items-center dark">
                    <div class="max-w-md space-y-3 z-20">
                        <span class="text-[9px] tracking-widest uppercase text-sky-400 font-mono">Dimension 01 / Streak Length</span>
                        <h2 class="text-3xl font-serif font-light text-white block">Consistency is Your Length.</h2>
                        <p class="text-xs text-zinc-400 leading-relaxed font-serif">
                            Each consecutive day you complete a habit extends your fuselage. A longer streak builds internal stability, making you resilient against the winds of disruption.
                        </p>
                    </div>
                </section>

                <section class="section blueprint-content wingspan flex items-center justify-end text-right dark">
                    <div class="max-w-md space-y-3 z-20">
                        <span class="text-[9px] tracking-widest uppercase text-sky-400 font-mono">Dimension 02 / Balance</span>
                        <h2 class="text-3xl font-serif font-light text-white block">Habit Variety is Your Wingspan.</h2>
                        <p class="text-xs text-zinc-400 leading-relaxed font-serif">
                            Your habits must span across physical health, mental focus, and professional drive. A balanced wingspan allows you to glide smoothly through life's turbulence.
                        </p>
                    </div>
                </section>

                <section class="section blueprint-content phalange flex items-center dark">
                    <div class="max-w-md space-y-3 z-20">
                        <span class="text-[9px] tracking-widest uppercase text-sky-400 font-mono">Dimension 03 / The Details</span>
                        <h2 class="text-3xl font-serif font-light text-white block">Tiny Actions, Huge Elevation.</h2>
                        <p class="text-xs text-zinc-400 leading-relaxed font-serif">
                            Do not underestimate the small adjustments. A 1% shift in a daily action compound over a year, shifting your trajectory entirely.
                        </p>
                    </div>
                </section>
            </div>

            <!-- Section 3: Ground / Parallax Cloud Flight -->
            <div class="ground-container">
                <div class="parallax ground"></div>
                <div class="parallax clouds"></div>
                
                <section class="section flex items-center justify-center text-center text-white">
                    <div class="max-w-lg space-y-4 bg-black/40 backdrop-blur-md p-8 rounded-lg border border-white/10 z-20">
                        <span class="text-[9px] tracking-widest uppercase text-zinc-300 font-mono">Level 04 / Steady Cruise</span>
                        <h2 class="text-3xl font-serif font-light">Above the Noise.</h2>
                        <p class="text-xs text-zinc-300 leading-relaxed">
                            When daily routines turn automatic, you rise above the friction. Habits clear your mind's airspace, freeing energy to focus on what matters most.
                        </p>
                    </div>
                </section>
            </div>

            <!-- Section 4: Deep Glide / Flight Sunset -->
            <div class="sunset-container relative">
                <div class="parallax sunset"></div>
                
                <section class="section end flex flex-col justify-between text-white">
                    <div></div>
                    <div class="max-w-xl space-y-4 z-20">
                        <span class="text-[9px] tracking-widest uppercase text-amber-400 font-mono font-bold">Horizon 05 / Autopilot</span>
                        <h2 class="text-4xl md:text-5xl font-serif font-light leading-tight">Your Destination Awaits.</h2>
                        <p class="text-xs text-zinc-200 leading-relaxed font-serif italic max-w-sm">
                            "Motivation is what gets you started. Habit is what keeps you going." Set your path, take off, and fly towards a better you.
                        </p>
                    </div>

                    <div class="pt-8 pb-16 z-20">
                        <Link
                            v-if="$page.props.auth?.user"
                            href="/dashboard"
                            class="inline-block px-8 py-3.5 text-xs font-semibold uppercase tracking-widest bg-white text-zinc-950 hover:bg-zinc-200 transition duration-300 rounded shadow-lg transform hover:-translate-y-0.5"
                        >
                            Enter Dashboard
                        </Link>
                        <Link
                            v-else
                            href="/register"
                            class="inline-block px-8 py-3.5 text-xs font-semibold uppercase tracking-widest bg-white text-zinc-950 hover:bg-zinc-200 transition duration-300 rounded shadow-lg transform hover:-translate-y-0.5"
                        >
                            Get Started
                        </Link>
                    </div>
                </section>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap');

.main-container {
    margin: 0;
    min-height: 100vh;
    width: 100%;
    font-family: 'Instrument Sans', sans-serif;
    overflow-x: hidden;
    position: relative;
}

canvas {
    position: fixed;
    z-index: 10;
    top: 0;
    left: 0;
    pointer-events: none;
    visibility: hidden;
    opacity: 0;
    width: 100vw;
    height: 100vh;
}

.loading-screen {
    position: fixed;
    z-index: 999;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: #131C2A;
    display: flex;
    align-items: center;
    justify-content: center;
}

.loader-content {
    display: flex;
    flex-col: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.loader-percent {
    font-size: 3rem;
    font-weight: 300;
    color: #ffffff;
    letter-spacing: -2px;
}

.content {
    position: relative;
    z-index: 1;
}

.section {
    position: relative;
    padding: 2rem 10vw;
    width: 100vw;
    height: 100vh;
    box-sizing: border-box;
}

.first-section {
    background: transparent;
    z-index: 15;
}

.blueprint {
    position: relative;
    background-color: #131C2A;
    background-image: 
        linear-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.08) 1px, transparent 1px),
        linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
    background-size: 100px 100px, 100px 100px, 20px 20px, 20px 20px;
    background-position: -2px -2px, -2px -2px, -1px -1px, -1px -1px;
    background-attachment: fixed;
}

.blueprint-svg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    pointer-events: none;
    visibility: hidden;
    z-index: 12;
}

.blueprint-content {
    background: transparent;
}

.dark {
    color: white;
}

.ground-container {
    position: relative;
    overflow: hidden;
    height: 100vh;
    width: 100vw;
}

.sunset-container {
    position: relative;
    overflow: hidden;
    height: 100vh;
    width: 100vw;
}

.parallax {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: -150px;
    background-repeat: no-repeat;
    background-position: top center;
    background-size: cover;
    transform-origin: top center;
}

.ground {
    z-index: 1;
    background-image: url("https://assets.codepen.io/557388/background-reduced.jpg");
}

.clouds {
    z-index: 8;
    background-image: url("https://assets.codepen.io/557388/clouds.png");
}

.sunset {
    z-index: 1;
    background-image: url("https://assets.codepen.io/557388/sunset-reduced.jpg");
}

.scroll-cta {
    display: flex;
    align-items: center;
    opacity: 0;
}

.arrow-down {
    width: 8px;
    height: 8px;
    border-right: 1.5px solid #555;
    border-bottom: 1.5px solid #555;
    transform: rotate(45deg);
    animation: bounce 2s infinite;
}

@keyframes bounce {
    0%, 100% { transform: translateY(0) rotate(45deg); }
    50% { transform: translateY(4px) rotate(45deg); }
}

font-serif {
    font-family: 'Playfair Display', serif;
}
</style>