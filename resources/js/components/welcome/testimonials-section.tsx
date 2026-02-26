import { Quote } from 'lucide-react';
import { useEffect, useRef } from 'react';

import { testimonialsData as alumniData } from './testimonials-data';

/* ── Pixel animation (from PixelCard, centre-outward appear + shimmer) ── */
const COLORS = ['#7dd3fc', '#60a5fa', '#818cf8', '#38bdf8'];
const GAP = 6;
const SPEED = 35;
const CANVAS_OPACITY = 0.3;

class Pixel {
    ctx: CanvasRenderingContext2D;
    x: number;
    y: number;
    color: string;
    speed: number;
    size = 0;
    sizeStep: number;
    minSize = 0.5;
    maxSizeInt = 2;
    maxSize: number;
    delay: number;
    counter = 0;
    counterStep: number;
    isIdle = false;
    isReverse = false;
    isShimmer = false;

    constructor(
        canvas: HTMLCanvasElement,
        ctx: CanvasRenderingContext2D,
        x: number,
        y: number,
        color: string,
        speed: number,
        delay: number,
    ) {
        this.ctx = ctx;
        this.x = x;
        this.y = y;
        this.color = color;
        this.speed = (Math.random() * 0.8 + 0.1) * speed;
        this.sizeStep = Math.random() * 0.4;
        this.maxSize =
            Math.random() * (this.maxSizeInt - this.minSize) + this.minSize;
        this.delay = delay;
        this.counterStep =
            Math.random() * 4 + (canvas.width + canvas.height) * 0.01;
    }

    draw() {
        const off = this.maxSizeInt * 0.5 - this.size * 0.5;
        this.ctx.fillStyle = this.color;
        this.ctx.fillRect(this.x + off, this.y + off, this.size, this.size);
    }

    appear() {
        this.isIdle = false;
        if (this.counter <= this.delay) {
            this.counter += this.counterStep;
            return;
        }
        if (this.size >= this.maxSize) this.isShimmer = true;
        if (this.isShimmer) this.shimmer();
        else this.size += this.sizeStep;
        this.draw();
    }

    disappear() {
        this.isShimmer = false;
        this.counter = 0;
        if (this.size <= 0) {
            this.isIdle = true;
            return;
        }
        this.size -= 0.1;
        this.draw();
    }

    shimmer() {
        if (this.size >= this.maxSize) this.isReverse = true;
        else if (this.size <= this.minSize) this.isReverse = false;
        this.size += this.isReverse ? -this.speed : this.speed;
    }
}

function getSpeed(v: number) {
    return v <= 0 ? 0 : v >= 100 ? 0.1 : v * 0.001;
}

function usePixelAnimation(
    canvasRef: React.RefObject<HTMLCanvasElement | null>,
    containerRef: React.RefObject<HTMLElement | null>,
) {
    const pixelsRef = useRef<Pixel[]>([]);
    const animRef = useRef<number | null>(null);
    const prevTime = useRef(performance.now());

    useEffect(() => {
        const container = containerRef.current;
        const canvas = canvasRef.current;
        if (!container || !canvas) return;

        const init = () => {
            const { width: w, height: h } = container.getBoundingClientRect();
            const width = Math.floor(w);
            const height = Math.floor(h);
            const ctx = canvas.getContext('2d');
            if (!ctx) return;
            canvas.width = width;
            canvas.height = height;
            const pxs: Pixel[] = [];
            for (let x = 0; x < width; x += GAP) {
                for (let y = 0; y < height; y += GAP) {
                    const dx = x - width / 2;
                    const dy = y - height / 2;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    pxs.push(
                        new Pixel(
                            canvas,
                            ctx,
                            x,
                            y,
                            COLORS[Math.floor(Math.random() * COLORS.length)],
                            getSpeed(SPEED),
                            dist,
                        ),
                    );
                }
            }
            pixelsRef.current = pxs;
        };

        init();
        const obs = new ResizeObserver(init);
        obs.observe(container);
        return () => {
            obs.disconnect();
            if (animRef.current) cancelAnimationFrame(animRef.current);
        };
    }, [canvasRef, containerRef]);

    const doAnimate = (fn: 'appear' | 'disappear') => {
        if (animRef.current) cancelAnimationFrame(animRef.current);
        const loop = () => {
            animRef.current = requestAnimationFrame(loop);
            const now = performance.now();
            if (now - prevTime.current < 1000 / 60) return;
            prevTime.current = now;
            const ctx = canvasRef.current?.getContext('2d');
            if (!ctx || !canvasRef.current) return;
            ctx.clearRect(
                0,
                0,
                canvasRef.current.width,
                canvasRef.current.height,
            );
            let allIdle = true;
            for (const p of pixelsRef.current) {
                p[fn]();
                if (!p.isIdle) allIdle = false;
            }
            if (allIdle && animRef.current) {
                cancelAnimationFrame(animRef.current);
                animRef.current = null;
            }
        };
        loop();
    };

    return {
        onEnter: () => doAnimate('appear'),
        onLeave: () => doAnimate('disappear'),
    };
}

/* ── Alumni card ── */
function AlumniCard({ item }: { item: (typeof alumniData)[number] }) {
    const containerRef = useRef<HTMLDivElement>(null);
    const canvasRef = useRef<HTMLCanvasElement>(null);
    const { onEnter, onLeave } = usePixelAnimation(canvasRef, containerRef);

    return (
        <article
            ref={containerRef}
            className="group relative h-full overflow-hidden rounded-3xl border border-[oklch(0.579_0.191_252)]/20 bg-white/60 transition-colors hover:border-[oklch(0.725_0.175_55)]/25 hover:bg-white/80"
            onMouseEnter={onEnter}
            onMouseLeave={onLeave}
        >
            {/* Pixel canvas */}
            <canvas
                ref={canvasRef}
                className="pointer-events-none absolute inset-0 h-full w-full"
                style={{ opacity: CANVAS_OPACITY }}
            />

            {/* Content */}
            <div className="relative z-10 flex h-full flex-col p-6 lg:p-8">
                <div className="grow">
                    <p className="text-left text-[14px] leading-[1.7] font-medium text-[oklch(0.25_0.12_252)]">
                        "{item.text}"
                    </p>
                </div>

                <div className="mt-8 flex items-center gap-3">
                    <img
                        src={item.avatar}
                        alt={item.name}
                        width={48}
                        height={48}
                        loading="lazy"
                        className="h-12 w-12 rounded-full border border-[oklch(0.579_0.191_252)]/20 object-cover grayscale transition-all group-hover:grayscale-0"
                    />
                    <div className="flex flex-col">
                        <p className="text-[14px] font-bold tracking-tight text-[oklch(0.15_0.15_252)]">
                            {item.name}
                        </p>
                        <p className="text-[11px] font-medium text-[oklch(0.725_0.175_55)]/70">
                            {item.role}
                        </p>
                    </div>
                </div>
            </div>
        </article>
    );
}

export function TestimonialsSection() {
    return (
        <section
            id="testimonials"
            className="relative overflow-hidden bg-white py-16 lg:py-20"
        >
            <div className="relative z-10 mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                <div className="mb-12 text-center">
                    <h2 className="font-display text-4xl font-bold text-[oklch(0.15_0.15_252)] lg:text-5xl">
                        What Our{' '}
                        <span className="text-[oklch(0.725_0.175_55)]">
                            Alumni
                        </span>{' '}
                        Say
                    </h2>
                    <p className="mt-3 text-sm text-[oklch(0.35_0.10_252)]">
                        Voices from the VCET community across the globe
                    </p>
                </div>

                <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    {alumniData.map((item, i) => (
                        <AlumniCard key={i} item={item} />
                    ))}
                </div>
            </div>

            <div className="pointer-events-none absolute top-1/2 left-1/2 h-[500px] w-[500px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[oklch(0.725_0.175_55)]/3 blur-[100px]" />
        </section>
    );
}
