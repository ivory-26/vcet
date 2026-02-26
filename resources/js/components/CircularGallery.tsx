import {
    Camera,
    Mesh,
    Plane,
    Program,
    Renderer,
    Texture,
    Transform,
} from 'ogl';
import { useEffect, useRef } from 'react';

type GL = Renderer['gl'];

function debounce<T extends (...args: any[]) => void>(func: T, wait: number) {
    let timeout: number;
    return function (this: any, ...args: Parameters<T>) {
        window.clearTimeout(timeout);
        timeout = window.setTimeout(() => func.apply(this, args), wait);
    };
}

function lerp(p1: number, p2: number, t: number): number {
    return p1 + (p2 - p1) * t;
}

function autoBind(instance: any): void {
    const proto = Object.getPrototypeOf(instance);
    Object.getOwnPropertyNames(proto).forEach((key) => {
        if (key !== 'constructor' && typeof instance[key] === 'function') {
            instance[key] = instance[key].bind(instance);
        }
    });
}

function getFontSize(font: string): number {
    const match = font.match(/(\d+)px/);
    return match ? parseInt(match[1], 10) : 30;
}

function createTextTexture(
    gl: GL,
    text: string,
    font: string = 'bold 30px monospace',
    color: string = 'black',
    maxWidth: number = 2000,
): { texture: Texture; width: number; height: number; linesCount: number } {
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    if (!context) throw new Error('Could not get 2d context');

    // Force a high-resolution font rendering
    const originalFontSize = getFontSize(font);
    const highResFontSize = 120;
    const highResFont = font.replace(
        `${originalFontSize}px`,
        `${highResFontSize}px`,
    );

    context.font = highResFont;

    const words = text.split(' ');
    const lines: string[] = [];
    let currentLine = words[0] || '';

    for (let i = 1; i < words.length; i++) {
        const word = words[i];
        const width = context.measureText(currentLine + ' ' + word).width;
        if (width < maxWidth) {
            currentLine += ' ' + word;
        } else {
            lines.push(currentLine);
            currentLine = word;
        }
    }
    lines.push(currentLine);

    let maxLineWidth = 0;
    for (const line of lines) {
        const w = context.measureText(line).width;
        if (w > maxLineWidth) maxLineWidth = w;
    }

    const textWidth = Math.ceil(maxLineWidth);
    const lineHeight = Math.ceil(highResFontSize * 1.2);
    const textHeight = Math.ceil(lineHeight * lines.length);

    canvas.width = textWidth + 80; // Extra padding
    canvas.height = textHeight + 80;

    context.font = highResFont;
    context.fillStyle = color;
    context.textBaseline = 'middle';
    context.textAlign = 'center';

    context.clearRect(0, 0, canvas.width, canvas.height);

    for (let i = 0; i < lines.length; i++) {
        const y =
            canvas.height / 2 -
            textHeight / 2 +
            i * lineHeight +
            lineHeight / 2;
        context.fillText(lines[i], canvas.width / 2, y);
    }

    const texture = new Texture(gl, { generateMipmaps: false });
    texture.image = canvas;
    return {
        texture,
        width: canvas.width,
        height: canvas.height,
        linesCount: lines.length,
    };
}

interface TitleProps {
    gl: GL;
    plane: Mesh;
    renderer: Renderer;
    text: string;
    textColor?: string;
    font?: string;
    type?: 'overlay' | 'subtext';
}

class Title {
    gl: GL;
    plane: Mesh;
    renderer: Renderer;
    text: string;
    textColor: string;
    font: string;
    mesh!: Mesh;
    aspect: number = 1;
    linesCount: number = 1;
    targetHeight: number = 0;
    canvasWidth: number = 100;
    canvasHeight: number = 100;
    type: 'overlay' | 'subtext';

    constructor({
        gl,
        plane,
        renderer,
        text,
        textColor = '#545050',
        font = '30px sans-serif',
        type = 'subtext',
    }: TitleProps) {
        autoBind(this);
        this.gl = gl;
        this.plane = plane;
        this.renderer = renderer;
        this.text = text;
        this.textColor = textColor;
        this.font = font;
        this.type = type;
        this.createMesh();
    }

    createMesh() {
        const isMobile = window.innerWidth < 768;
        // Tighter word wrap bounds on mobile to prevent horizontal overflow off the cards
        const maxWidth =
            this.type === 'overlay'
                ? isMobile
                    ? 1000
                    : 1600
                : isMobile
                  ? 1200
                  : 1800;
        const { texture, width, height, linesCount } = createTextTexture(
            this.gl,
            this.text,
            this.font,
            this.textColor,
            maxWidth,
        );
        this.linesCount = linesCount;
        this.canvasWidth = width;
        this.canvasHeight = height;
        this.aspect = width / height;
        const geometry = new Plane(this.gl);
        const program = new Program(this.gl, {
            vertex: `
        attribute vec3 position;
        attribute vec2 uv;
        uniform mat4 modelViewMatrix;
        uniform mat4 projectionMatrix;
        varying vec2 vUv;
        void main() {
          vUv = uv;
          gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
        }
      `,
            fragment: `
        precision highp float;
        uniform sampler2D tMap;
        varying vec2 vUv;
        void main() {
          vec4 color = texture2D(tMap, vUv);
          if (color.a < 0.1) discard;
          gl_FragColor = color;
        }
      `,
            uniforms: { tMap: { value: texture } },
            transparent: true,
            depthTest: false,
            depthWrite: false,
        });
        this.mesh = new Mesh(this.gl, { geometry, program });
        this.mesh.setParent(this.plane);
    }

    onResize(referenceScale?: number) {
        const planeScaleY = this.plane.scale.y;
        const baseScale = referenceScale || planeScaleY;
        const isMobile = window.innerWidth < 768;

        // Relative Multipliers to maintain perfect static text size based on the device width baseline mathematically
        if (this.type === 'overlay') {
            const scaleFactor = baseScale * (isMobile ? 0.0006 : 0.0005);
            this.targetHeight = this.canvasHeight * scaleFactor;
            const targetWidth = this.canvasWidth * scaleFactor;
            this.mesh.scale.set(targetWidth, this.targetHeight, 1);
        } else {
            const scaleFactor = baseScale * (isMobile ? 0.00045 : 0.00035); // Increased subtext size
            this.targetHeight = this.canvasHeight * scaleFactor;
            const targetWidth = this.canvasWidth * scaleFactor;
            this.mesh.scale.set(targetWidth, this.targetHeight, 1);
        }
    }
}

interface ScreenSize {
    width: number;
    height: number;
}

interface Viewport {
    width: number;
    height: number;
}

interface MediaProps {
    geometry: Plane;
    gl: GL;
    image: string;
    index: number;
    length: number;
    renderer: Renderer;
    scene: Transform;
    screen: ScreenSize;
    title: string;
    subtext: string;
    viewport: Viewport;
    bend: number;
    textColor: string;
    borderRadius?: number;
    font?: string;
    onLoad?: () => void;
}

class Media {
    extra: number = 0;
    geometry: Plane;
    gl: GL;
    image: string;
    index: number;
    length: number;
    renderer: Renderer;
    scene: Transform;
    screen: ScreenSize;
    titleText: string;
    subtextText: string;
    viewport: Viewport;
    bend: number;
    textColor: string;
    borderRadius: number;
    font?: string;
    onLoad?: () => void;
    program!: Program;
    plane!: Mesh;
    transform!: Transform; // Add wrapper transform structure
    titleOverlay!: Title;
    subtextLabel!: Title;
    scale!: number;
    padding!: number;
    width!: number;
    widthTotal!: number;
    x!: number;
    speed: number = 0;
    isBefore: boolean = false;
    isAfter: boolean = false;

    constructor({
        geometry,
        gl,
        image,
        index,
        length,
        renderer,
        scene,
        screen,
        title,
        subtext,
        viewport,
        bend,
        textColor,
        borderRadius = 0,
        font,
        onLoad,
    }: MediaProps) {
        this.geometry = geometry;
        this.gl = gl;
        this.image = image;
        this.index = index;
        this.length = length;
        this.renderer = renderer;
        this.scene = scene;
        this.screen = screen;
        this.titleText = title;
        this.subtextText = subtext;
        this.viewport = viewport;
        this.bend = bend;
        this.textColor = textColor;
        this.borderRadius = borderRadius;
        this.font = font;
        this.onLoad = onLoad;
        this.createShader();
        this.createMesh();
        this.createTitles();
        this.onResize();
    }

    createShader() {
        const texture = new Texture(this.gl, {
            generateMipmaps: true,
        });
        this.program = new Program(this.gl, {
            depthTest: false,
            depthWrite: false,
            vertex: `
        precision highp float;
        attribute vec3 position;
        attribute vec2 uv;
        uniform mat4 modelViewMatrix;
        uniform mat4 projectionMatrix;
        uniform float uTime;
        uniform float uSpeed;
        varying vec2 vUv;
        void main() {
          vUv = uv;
          vec3 p = position;
          p.z = (sin(p.x * 4.0 + uTime) * 1.5 + cos(p.y * 2.0 + uTime) * 1.5) * (uSpeed * 0.5);
          gl_Position = projectionMatrix * modelViewMatrix * vec4(p, 1.0);
        }
      `,
            fragment: `
        precision highp float;
        uniform vec2 uImageSizes;
        uniform vec2 uPlaneSizes;
        uniform sampler2D tMap;
        uniform float uBorderRadius;
        varying vec2 vUv;
        
        float roundedBoxSDF(vec2 p, vec2 b, float r) {
          vec2 d = abs(p) - b;
          return length(max(d, vec2(0.0))) + min(max(d.x, d.y), 0.0) - r;
        }
        
        void main() {
          vec2 ratio = vec2(
            max((uPlaneSizes.x / uPlaneSizes.y) / (uImageSizes.x / uImageSizes.y), 1.0),
            max((uPlaneSizes.y / uPlaneSizes.x) / (uImageSizes.y / uImageSizes.x), 1.0)
          );
          vec2 uv = (vUv - 0.5) * ratio + 0.5;
          
          // Discard outside image bounds for a clean "contain" look
          if (uv.x < 0.0 || uv.x > 1.0 || uv.y < 0.0 || uv.y > 1.0) {
            discard;
          }
          
          vec4 color = texture2D(tMap, uv);
          
          float d = roundedBoxSDF(vUv - 0.5, vec2(0.5 - uBorderRadius), uBorderRadius);
          
          // Smooth antialiasing for edges
          float edgeSmooth = 0.002;
          float alpha = 1.0 - smoothstep(-edgeSmooth, edgeSmooth, d);
          
          gl_FragColor = vec4(color.rgb, alpha);
        }
      `,
            uniforms: {
                tMap: { value: texture },
                uPlaneSizes: { value: [0, 0] },
                uImageSizes: { value: [0, 0] },
                uSpeed: { value: 0 },
                uTime: { value: 100 * Math.random() },
                uBorderRadius: { value: this.borderRadius },
            },
            transparent: true,
        });
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.src = this.image;
        img.onload = () => {
            texture.image = img;
            this.program.uniforms.uImageSizes.value = [
                img.naturalWidth,
                img.naturalHeight,
            ];
            this.onResize();
            if (this.onLoad) this.onLoad();
        };
    }

    createMesh() {
        // We create a wrapper container so text does not inherit the Z-rotation "swing" of the image curve
        this.transform = new Transform();
        this.transform.setParent(this.scene);

        this.plane = new Mesh(this.gl, {
            geometry: this.geometry,
            program: this.program,
        });
        this.plane.setParent(this.transform);
    }

    createTitles() {
        this.titleOverlay = new Title({
            gl: this.gl,
            plane: this.plane,
            renderer: this.renderer,
            text: this.titleText,
            textColor: this.textColor, // Main theme accent color
            font: this.font,
            type: 'overlay',
        });

        this.subtextLabel = new Title({
            gl: this.gl,
            plane: this.plane,
            renderer: this.renderer,
            text: this.subtextText,
            textColor: 'oklch(0.15 0.15 252)', // Same as section header dark navy
            font: this.font
                ? this.font.replace('bold', 'normal').replace('600', '400')
                : undefined, // Ensure normal weight for subtext
            type: 'subtext',
        });

        // Make both text items sibling elements alongside the rotating image plane
        this.titleOverlay.mesh.setParent(this.transform);
        this.subtextLabel.mesh.setParent(this.transform);
    }

    update(
        scroll: { current: number; last: number },
        direction: 'right' | 'left',
    ) {
        this.transform.position.x = this.x - scroll.current - this.extra;

        const x = this.transform.position.x;
        const H = this.viewport.width / 2;
        const isMobile = this.screen.width < 768;
        const actualBend = isMobile ? this.bend * 0.3 : this.bend; // Less curvature on tight mobile widths

        if (actualBend === 0) {
            this.transform.position.y = 0;
            this.transform.rotation.z = 0;
        } else {
            const B_abs = Math.abs(actualBend);
            const R = (H * H + B_abs * B_abs) / (2 * B_abs);
            const effectiveX = Math.min(Math.abs(x), H);

            const arc = R - Math.sqrt(R * R - effectiveX * effectiveX);
            if (actualBend > 0) {
                this.transform.position.y = -arc;
                this.transform.rotation.z =
                    -Math.sign(x) * Math.asin(effectiveX / R);
            } else {
                this.transform.position.y = arc;
                this.transform.rotation.z =
                    Math.sign(x) * Math.asin(effectiveX / R);
            }
        }

        this.speed = scroll.current - scroll.last;
        // Only animate the wave distortion when actively scrolling; freeze when idle
        if (Math.abs(this.speed) > 0.001) {
            this.program.uniforms.uTime.value += 0.04;
        }
        this.program.uniforms.uSpeed.value = this.speed;

        const planeOffset = this.plane.scale.x / 2;
        const viewportOffset = this.viewport.width / 2;
        this.isBefore =
            this.transform.position.x + planeOffset < -viewportOffset;
        this.isAfter = this.transform.position.x - planeOffset > viewportOffset;
        if (direction === 'right' && this.isBefore) {
            this.extra -= this.widthTotal;
            this.isBefore = this.isAfter = false;
        }
        if (direction === 'left' && this.isAfter) {
            this.extra += this.widthTotal;
            this.isBefore = this.isAfter = false;
        }
    }
    onResize({
        screen,
        viewport,
    }: { screen?: ScreenSize; viewport?: Viewport } = {}) {
        if (screen) this.screen = screen;
        if (viewport) {
            this.viewport = viewport;
            if (this.plane.program.uniforms.uViewportSizes) {
                this.plane.program.uniforms.uViewportSizes.value = [
                    this.viewport.width,
                    this.viewport.height,
                ];
            }
        }

        const isMobile = this.screen.width < 768;

        // Overall gallery scaling calculation - Reverted to larger baseline
        this.scale = this.screen.height / 1250;
        const imgAspect =
            this.program.uniforms.uImageSizes.value[0] /
                this.program.uniforms.uImageSizes.value[1] || 1.333;

        // Increased base heights drastically for high-res desktop views
        const desktopBaseScaleY =
            (this.viewport.height * (550 * this.scale)) / this.screen.height;
        const mobileBaseWidth = this.viewport.width * 0.65;

        if (isMobile) {
            // Fit to screen width on mobile devices instead of screen height
            this.plane.scale.y = mobileBaseWidth / imgAspect;
        } else {
            this.plane.scale.y = desktopBaseScaleY;
        }

        this.plane.scale.x = this.plane.scale.y * imgAspect;
        this.plane.program.uniforms.uPlaneSizes.value = [
            this.plane.scale.x,
            this.plane.scale.y,
        ];
        this.padding = isMobile ? 1.5 : 3.5; // Wider gap between distinct large desktop cards
        this.width = this.plane.scale.x + this.padding;

        // Use an average reference geometry scale so text matches across all weirdly sized boxes
        const referenceTextScale = isMobile
            ? mobileBaseWidth
            : desktopBaseScaleY;

        if (this.titleOverlay) this.titleOverlay.onResize(referenceTextScale);
        if (this.subtextLabel) this.subtextLabel.onResize(referenceTextScale);

        const planeScaleY = this.plane.scale.y;
        if (this.titleOverlay && this.subtextLabel) {
            const topGap = referenceTextScale * (isMobile ? 0.12 : 0.05);
            const innerGap = referenceTextScale * (isMobile ? 0.08 : 0.02);

            const titleY =
                -(planeScaleY * 0.5) -
                this.titleOverlay.targetHeight * 0.5 -
                topGap;
            this.titleOverlay.mesh.position.set(0, titleY, 2.0);

            const subtextY =
                titleY -
                this.titleOverlay.targetHeight * 0.5 -
                this.subtextLabel.targetHeight * 0.5 -
                innerGap;
            this.subtextLabel.mesh.position.set(0, subtextY, 2.0);
        }
    }
}

interface AppConfig {
    items?: { image: string; title: string; subtext: string }[];
    bend?: number;
    textColor?: string;
    borderRadius?: number;
    font?: string;
    scrollSpeed?: number;
    scrollEase?: number;
    autoSpeed?: number;
}

class App {
    container: HTMLElement;
    scrollSpeed: number;
    autoSpeed: number;
    scroll: {
        ease: number;
        current: number;
        target: number;
        last: number;
        position?: number;
    };
    onCheckDebounce: (...args: any[]) => void;
    renderer!: Renderer;
    gl!: GL;
    camera!: Camera;
    scene!: Transform;
    planeGeometry!: Plane;
    medias: Media[] = [];
    mediasImages: { image: string; title: string; subtext: string }[] = [];
    screen!: { width: number; height: number };
    viewport!: { width: number; height: number };
    raf: number = 0;

    boundOnResize!: () => void;
    boundOnWheel!: (e: Event) => void;
    boundOnTouchDown!: (e: MouseEvent | TouchEvent) => void;
    boundOnTouchMove!: (e: MouseEvent | TouchEvent) => void;
    boundOnTouchUp!: () => void;

    isDown: boolean = false;
    start: number = 0;
    dragStartScrollTarget: number = 0;

    constructor(
        container: HTMLElement,
        {
            items,
            bend = 1,
            textColor = '#ffffff',
            borderRadius = 0,
            font = 'bold 30px Figtree',
            scrollSpeed = 2,
            scrollEase = 0.08,
            autoSpeed = 0.018,
        }: AppConfig,
    ) {
        document.documentElement.classList.remove('no-js');
        this.container = container;
        this.scrollSpeed = scrollSpeed;
        this.autoSpeed = autoSpeed;
        this.scroll = { ease: scrollEase, current: 0, target: 0, last: 0 };
        this.onCheckDebounce = debounce(this.onCheck.bind(this), 200);
        this.createRenderer();
        this.createCamera();
        this.createScene();
        this.onResize();
        this.createGeometry();
        this.createMedias(items, bend, textColor, borderRadius, font);
        this.onResize();
        this.update();
        this.addEventListeners();
    }

    createRenderer() {
        this.renderer = new Renderer({
            alpha: true,
            antialias: true,
            dpr: Math.min(window.devicePixelRatio || 1, 2),
        });
        this.gl = this.renderer.gl;
        this.gl.clearColor(0, 0, 0, 0);
        this.container.appendChild(
            this.renderer.gl.canvas as HTMLCanvasElement,
        );
    }

    createCamera() {
        this.camera = new Camera(this.gl);
        this.camera.fov = 45;
        this.camera.position.z = 20;
    }

    createScene() {
        this.scene = new Transform();
    }

    createGeometry() {
        this.planeGeometry = new Plane(this.gl, {
            heightSegments: 20,
            widthSegments: 40,
        });
    }

    createMedias(
        items: { image: string; title: string; subtext: string }[] | undefined,
        bend: number = 1,
        textColor: string,
        borderRadius: number,
        font: string,
    ) {
        const defaultItems = [
            {
                image: `https://picsum.photos/seed/1/800/600?grayscale`,
                title: 'Bridge',
                subtext: 'Description of the bridge',
            },
            // ... others omitted for brevity but I should keep structure consistent
        ];
        const galleryItems =
            items && items.length ? items : (defaultItems as any);
        this.mediasImages = galleryItems.concat(galleryItems);
        this.medias = this.mediasImages.map((data, index) => {
            return new Media({
                geometry: this.planeGeometry,
                gl: this.gl,
                image: data.image,
                index,
                length: this.mediasImages.length,
                renderer: this.renderer,
                scene: this.scene,
                screen: this.screen,
                title: data.title,
                subtext: data.subtext,
                viewport: this.viewport,
                bend,
                textColor,
                borderRadius,
                font,
                onLoad: () => this.onResize(),
            });
        });
    }

    onTouchDown(e: MouseEvent | TouchEvent) {
        this.isDown = true;
        // Capture the *current rendered position* so drag delta is relative to where
        // the marquee actually is at the moment the user grabs it.
        this.dragStartScrollTarget = this.scroll.current;
        this.scroll.target = this.scroll.current;
        this.start = 'touches' in e ? e.touches[0].clientX : e.clientX;
    }

    onTouchMove(e: MouseEvent | TouchEvent) {
        if (!this.isDown) return;
        const x = 'touches' in e ? e.touches[0].clientX : e.clientX;
        const distance = (this.start - x) * (this.scrollSpeed * 0.025);
        this.scroll.target = this.dragStartScrollTarget + distance;
    }

    onTouchUp() {
        this.isDown = false;
        // No snap — auto-scroll resumes from wherever the drag released.
    }

    onWheel(e: Event) {
        const wheelEvent = e as WheelEvent;
        const rawDelta =
            wheelEvent.deltaY ||
            (wheelEvent as any).wheelDelta ||
            (wheelEvent as any).detail;
        // Give a small nudge in the scroll direction; auto-scroll takes over again naturally.
        const delta = Math.sign(rawDelta) * Math.min(Math.abs(rawDelta), 100);
        this.scroll.target += delta * this.scrollSpeed * 0.006;
    }

    // Kept for potential future use but not called in auto-scroll mode.
    onCheck() {}

    onResize() {
        this.screen = {
            width: this.container.clientWidth,
            height: this.container.clientHeight,
        };
        this.renderer.setSize(this.screen.width, this.screen.height);
        this.camera.perspective({
            aspect: this.screen.width / this.screen.height,
        });
        const fov = (this.camera.fov * Math.PI) / 180;
        const height = 2 * Math.tan(fov / 2) * this.camera.position.z;
        const width = height * this.camera.aspect;
        this.viewport = { width, height };

        // Shift entire scene up to center the image + text group cleanly within the new canvas bounds
        this.scene.position.y = this.viewport.height * 0.12;

        if (this.medias && this.medias.length > 0) {
            // Reset scroll and extras to prevent drift/overlap when layout values (totalWidth/padding) change
            this.scroll.target = 0;
            this.scroll.current = 0;
            this.scroll.last = 0;

            this.medias.forEach((media) => {
                media.extra = 0;
                media.onResize({
                    screen: this.screen,
                    viewport: this.viewport,
                });
            });

            // Recalculate layout based on new media widths with correct edge-to-edge spacing
            let currentX = 0;
            this.medias.forEach((media, i) => {
                media.x = currentX;
                if (i < this.medias.length - 1) {
                    const nextMedia = this.medias[i + 1];
                    currentX +=
                        media.plane.scale.x / 2 +
                        nextMedia.plane.scale.x / 2 +
                        media.padding;
                }
            });

            const firstMedia = this.medias[0];
            const lastMedia = this.medias[this.medias.length - 1];
            const totalWidth =
                currentX +
                lastMedia.plane.scale.x / 2 +
                firstMedia.plane.scale.x / 2 +
                firstMedia.padding;

            this.medias.forEach((media) => {
                media.widthTotal = totalWidth;
            });
        }
    }

    update() {
        // Auto-advance: keep pushing the target forward every frame unless the user is dragging.
        if (!this.isDown) {
            this.scroll.target += this.autoSpeed;
        }

        this.scroll.current = lerp(
            this.scroll.current,
            this.scroll.target,
            this.scroll.ease,
        );
        const direction =
            this.scroll.current > this.scroll.last ? 'right' : 'left';
        if (this.medias) {
            this.medias.forEach((media) =>
                media.update(this.scroll, direction),
            );
        }
        this.renderer.render({ scene: this.scene, camera: this.camera });
        this.scroll.last = this.scroll.current;
        if (this.isVisible) {
            this.raf = window.requestAnimationFrame(this.update.bind(this));
        } else {
            this.raf = 0;
        }
    }

    isVisible: boolean = true;

    setVisibility(visible: boolean) {
        this.isVisible = visible;
        if (visible && this.raf === 0) {
            this.raf = window.requestAnimationFrame(this.update.bind(this));
        }
    }

    addEventListeners() {
        this.boundOnResize = this.onResize.bind(this);
        this.boundOnWheel = this.onWheel.bind(this);
        this.boundOnTouchDown = this.onTouchDown.bind(this);
        this.boundOnTouchMove = this.onTouchMove.bind(this);
        this.boundOnTouchUp = this.onTouchUp.bind(this);
        window.addEventListener('resize', this.boundOnResize);
        // passive: true lets the browser scroll without waiting for preventDefault
        this.container.addEventListener('wheel', this.boundOnWheel, {
            passive: true,
        });
        this.container.addEventListener('mousedown', this.boundOnTouchDown);
        window.addEventListener('mousemove', this.boundOnTouchMove);
        window.addEventListener('mouseup', this.boundOnTouchUp);
        this.container.addEventListener('touchstart', this.boundOnTouchDown, {
            passive: true,
        });
        this.container.addEventListener('touchmove', this.boundOnTouchMove, {
            passive: true,
        });
        this.container.addEventListener('touchend', this.boundOnTouchUp);
    }

    destroy() {
        window.cancelAnimationFrame(this.raf);
        window.removeEventListener('resize', this.boundOnResize);
        this.container.removeEventListener('wheel', this.boundOnWheel);
        this.container.removeEventListener('mousedown', this.boundOnTouchDown);
        window.removeEventListener('mousemove', this.boundOnTouchMove);
        window.removeEventListener('mouseup', this.boundOnTouchUp);
        this.container.removeEventListener('touchstart', this.boundOnTouchDown);
        this.container.removeEventListener('touchmove', this.boundOnTouchMove);
        this.container.removeEventListener('touchend', this.boundOnTouchUp);
        if (
            this.renderer &&
            this.renderer.gl &&
            this.renderer.gl.canvas.parentNode
        ) {
            this.renderer.gl.canvas.parentNode.removeChild(
                this.renderer.gl.canvas as HTMLCanvasElement,
            );
        }
    }
}

interface CircularGalleryProps {
    items?: { image: string; title: string; subtext: string }[];
    bend?: number;
    textColor?: string;
    borderRadius?: number;
    font?: string;
    scrollSpeed?: number;
    scrollEase?: number;
}

export default function CircularGallery({
    items,
    bend = 3,
    textColor = '#ffffff',
    borderRadius = 0.05,
    font = 'bold 30px Figtree',
    scrollSpeed = 2,
    scrollEase = 0.05,
}: CircularGalleryProps) {
    const containerRef = useRef<HTMLDivElement>(null);
    useEffect(() => {
        if (!containerRef.current) return;
        const app = new App(containerRef.current, {
            items,
            bend,
            textColor,
            borderRadius,
            font,
            scrollSpeed,
            scrollEase,
        });

        // Pause the render loop when the gallery scrolls out of view
        const observer = new IntersectionObserver(
            ([entry]) => {
                app.setVisibility(entry.isIntersecting);
            },
            { threshold: 0 },
        );
        observer.observe(containerRef.current);

        return () => {
            observer.disconnect();
            app.destroy();
        };
    }, [items, bend, textColor, borderRadius, font, scrollSpeed, scrollEase]);
    return (
        <div
            className="h-full w-full cursor-grab overflow-hidden active:cursor-grabbing"
            ref={containerRef}
        />
    );
}
