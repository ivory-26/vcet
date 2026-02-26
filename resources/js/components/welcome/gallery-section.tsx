import { useEffect, useRef, useState, useCallback } from 'react';
import { Camera } from 'lucide-react';
import { gsap } from 'gsap';

/* ───────────────────────────── data ───────────────────────────── */

const galleryImages = [
    {
        src: 'https://images.unsplash.com/photo-1562774053-701939374585?w=800&h=600&fit=crop',
        caption: 'Campus Aerial View',
    },
    {
        src: 'https://images.unsplash.com/photo-1523050854058-8df90110c476?w=800&h=600&fit=crop',
        caption: 'Research Labs',
    },
    {
        src: 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=800&h=600&fit=crop',
        caption: 'Graduation Day',
    },
    {
        src: 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&h=600&fit=crop',
        caption: 'Student Workshop',
    },
    {
        src: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&h=600&fit=crop',
        caption: 'Team Collaboration',
    },
    {
        src: 'https://images.unsplash.com/photo-1559223607-a43c990c692c?w=800&h=600&fit=crop',
        caption: 'Sports Festival',
    },
];

const GOLD_FALLBACK = '200, 170, 50';

/* ────────────────── content-aware colour extraction ────────────────── */

/** Sample an image via a hidden canvas and return the most vibrant colour as "r, g, b". */
function extractDominantColor(src: string): Promise<string> {
    return new Promise((resolve) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            try {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d', {
                    willReadFrequently: true,
                });
                if (!ctx) {
                    resolve(GOLD_FALLBACK);
                    return;
                }

                const size = 64;
                canvas.width = size;
                canvas.height = size;
                ctx.drawImage(img, 0, 0, size, size);

                const data = ctx.getImageData(0, 0, size, size).data;
                const buckets = new Map<
                    string,
                    { r: number; g: number; b: number; count: number }
                >();

                for (let i = 0; i < data.length; i += 16) {
                    const r = data[i],
                        g = data[i + 1],
                        b = data[i + 2],
                        a = data[i + 3];
                    if (a < 128) {
                        continue;
                    }
                    const qr = Math.round(r / 32) * 32;
                    const qg = Math.round(g / 32) * 32;
                    const qb = Math.round(b / 32) * 32;
                    const key = `${qr},${qg},${qb}`;
                    const bucket = buckets.get(key);
                    if (bucket) {
                        bucket.r += r;
                        bucket.g += g;
                        bucket.b += b;
                        bucket.count++;
                    } else {
                        buckets.set(key, { r, g, b, count: 1 });
                    }
                }

                let best = GOLD_FALLBACK;
                let bestScore = -1;

                buckets.forEach(({ r, g, b, count }) => {
                    const ar = r / count,
                        ag = g / count,
                        ab = b / count;
                    const max = Math.max(ar, ag, ab);
                    const min = Math.min(ar, ag, ab);
                    const sat = max === 0 ? 0 : (max - min) / max;
                    const bri = max / 255;
                    const score =
                        sat *
                        bri *
                        Math.sqrt(count) *
                        (bri > 0.15 && bri < 0.92 ? 1 : 0.3);

                    if (score > bestScore) {
                        bestScore = score;
                        best = `${Math.round(ar)}, ${Math.round(ag)}, ${Math.round(ab)}`;
                    }
                });

                resolve(best);
            } catch {
                resolve(GOLD_FALLBACK);
            }
        };
        img.onerror = () => resolve(GOLD_FALLBACK);
        img.src = src;
    });
}

/** React hook: resolves an array of "r, g, b" dominant-colour strings for each image. */
function useImageColors(images: typeof galleryImages): string[] {
    const [colors, setColors] = useState<string[]>(
        images.map(() => GOLD_FALLBACK),
    );

    useEffect(() => {
        let cancelled = false;
        Promise.all(images.map((img) => extractDominantColor(img.src))).then(
            (result) => {
                if (!cancelled) {
                    setColors(result);
                }
            },
        );
        return () => {
            cancelled = true;
        };
        // images array is a module-level const – stable reference
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    return colors;
}

/* ────────────────── content-aware spotlight ────────────────── */

/**
 * A mouse-following spotlight whose colour dynamically matches
 * the dominant palette of the nearest gallery card.
 */
function ContentAwareSpotlight({
    gridRef,
    cardColors,
}: {
    gridRef: React.RefObject<HTMLDivElement | null>;
    cardColors: string[];
}) {
    const spotlightRef = useRef<HTMLDivElement | null>(null);

    useEffect(() => {
        if (!gridRef.current) {
            return;
        }

        const spotlight = document.createElement('div');
        spotlight.style.cssText = `
            position:fixed; width:450px; height:450px; border-radius:50%;
            pointer-events:none; z-index:200; opacity:0;
            transform:translate(-50%,-50%); mix-blend-mode:screen;
        `;
        document.body.appendChild(spotlight);
        spotlightRef.current = spotlight;

        const handleMouseMove = (e: MouseEvent) => {
            const grid = gridRef.current;
            const spot = spotlightRef.current;
            if (!grid || !spot) {
                return;
            }

            const rect = grid.getBoundingClientRect();
            const inside =
                e.clientX >= rect.left - 60 &&
                e.clientX <= rect.right + 60 &&
                e.clientY >= rect.top - 60 &&
                e.clientY <= rect.bottom + 60;

            if (!inside) {
                gsap.to(spot, {
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.out',
                });
                grid.querySelectorAll('.gallery-bento-card').forEach((c) => {
                    (c as HTMLElement).style.setProperty(
                        '--glow-intensity',
                        '0',
                    );
                });
                return;
            }

            const cards = grid.querySelectorAll('.gallery-bento-card');
            let minDist = Infinity;
            let nearestColor = GOLD_FALLBACK;

            cards.forEach((card, i) => {
                const cr = (card as HTMLElement).getBoundingClientRect();
                const cx = cr.left + cr.width / 2;
                const cy = cr.top + cr.height / 2;
                const dist = Math.hypot(e.clientX - cx, e.clientY - cy);
                const edgeDist = Math.max(
                    0,
                    dist - Math.max(cr.width, cr.height) / 2,
                );

                if (edgeDist < minDist) {
                    minDist = edgeDist;
                    nearestColor = cardColors[i] || GOLD_FALLBACK;
                }

                // per-card border glow tracking
                const relX = ((e.clientX - cr.left) / cr.width) * 100;
                const relY = ((e.clientY - cr.top) / cr.height) * 100;
                const intensity =
                    edgeDist <= 50
                        ? 1
                        : edgeDist <= 200
                          ? (200 - edgeDist) / 150
                          : 0;

                const el = card as HTMLElement;
                el.style.setProperty('--glow-x', `${relX}%`);
                el.style.setProperty('--glow-y', `${relY}%`);
                el.style.setProperty('--glow-intensity', intensity.toString());
            });

            spot.style.background = `radial-gradient(circle,
                rgba(${nearestColor}, 0.08) 0%,
                rgba(${nearestColor}, 0.04) 20%,
                rgba(${nearestColor}, 0.01) 35%,
                transparent 55%)`;

            gsap.to(spot, {
                left: e.clientX,
                top: e.clientY,
                duration: 0.08,
                ease: 'none',
            });

            const opacity =
                minDist <= 50 ? 1 : minDist <= 200 ? (200 - minDist) / 150 : 0;
            gsap.to(spot, { opacity, duration: 0.2, ease: 'power2.out' });
        };

        const handleLeave = () => {
            if (spotlightRef.current) {
                gsap.to(spotlightRef.current, {
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.out',
                });
            }
        };

        document.addEventListener('mousemove', handleMouseMove);
        document.addEventListener('mouseleave', handleLeave);

        return () => {
            document.removeEventListener('mousemove', handleMouseMove);
            document.removeEventListener('mouseleave', handleLeave);
            spotlightRef.current?.remove();
        };
    }, [gridRef, cardColors]);

    return null;
}

/* ────────────────── gallery card w/ particles + tilt ────────────────── */

function GalleryCard({
    image,
    glowColor,
}: {
    image: (typeof galleryImages)[0];
    glowColor: string;
}) {
    const cardRef = useRef<HTMLDivElement>(null);
    const particlesRef = useRef<HTMLDivElement[]>([]);
    const timeoutsRef = useRef<ReturnType<typeof setTimeout>[]>([]);
    const isHovered = useRef(false);

    useEffect(() => {
        const el = cardRef.current;
        if (!el) {
            return;
        }

        const handleEnter = () => {
            isHovered.current = true;
            const { width, height } = el.getBoundingClientRect();

            for (let i = 0; i < 10; i++) {
                const tid = setTimeout(() => {
                    if (!isHovered.current || !cardRef.current) {
                        return;
                    }
                    const p = document.createElement('div');
                    p.style.cssText = `
                        position:absolute; width:4px; height:4px; border-radius:50%;
                        background:rgba(${glowColor},0.9);
                        box-shadow:0 0 8px rgba(${glowColor},0.6);
                        pointer-events:none; z-index:50;
                        left:${Math.random() * width}px; top:${Math.random() * height}px;
                    `;
                    el.appendChild(p);
                    particlesRef.current.push(p);

                    gsap.fromTo(
                        p,
                        { scale: 0, opacity: 0 },
                        {
                            scale: 1,
                            opacity: 0.8,
                            duration: 0.4,
                            ease: 'back.out(1.7)',
                        },
                    );
                    gsap.to(p, {
                        x: (Math.random() - 0.5) * 80,
                        y: (Math.random() - 0.5) * 80,
                        duration: 2 + Math.random() * 2,
                        ease: 'none',
                        repeat: -1,
                        yoyo: true,
                    });
                    gsap.to(p, {
                        opacity: 0.2,
                        duration: 1.5,
                        ease: 'power2.inOut',
                        repeat: -1,
                        yoyo: true,
                    });
                }, i * 80);
                timeoutsRef.current.push(tid);
            }
        };

        const handleLeave = () => {
            isHovered.current = false;
            timeoutsRef.current.forEach(clearTimeout);
            timeoutsRef.current = [];
            particlesRef.current.forEach((p) => {
                gsap.to(p, {
                    scale: 0,
                    opacity: 0,
                    duration: 0.3,
                    onComplete: () => p.remove(),
                });
            });
            particlesRef.current = [];
            gsap.to(el, {
                rotateX: 0,
                rotateY: 0,
                duration: 0.4,
                ease: 'power2.out',
            });
        };

        const handleMove = (e: MouseEvent) => {
            const rect = el.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;

            gsap.to(el, {
                rotateX: ((y - cy) / cy) * -6,
                rotateY: ((x - cx) / cx) * 6,
                duration: 0.15,
                ease: 'power2.out',
                transformPerspective: 800,
            });
        };

        el.addEventListener('mouseenter', handleEnter);
        el.addEventListener('mouseleave', handleLeave);
        el.addEventListener('mousemove', handleMove);

        return () => {
            isHovered.current = false;
            el.removeEventListener('mouseenter', handleEnter);
            el.removeEventListener('mouseleave', handleLeave);
            el.removeEventListener('mousemove', handleMove);
            timeoutsRef.current.forEach(clearTimeout);
            particlesRef.current.forEach((p) => p.remove());
        };
    }, [glowColor]);

    return (
        <div
            ref={cardRef}
            className="gallery-bento-card group relative h-[200px] w-[280px] shrink-0 cursor-pointer overflow-hidden rounded-2xl border border-slate-200/50 bg-slate-50 transition-[box-shadow,transform] duration-300 sm:h-[260px] sm:w-[380px]"
            style={{ '--card-glow': glowColor } as React.CSSProperties}
        >
            <img
                src={image.src}
                alt={image.caption}
                crossOrigin="anonymous"
                width={800}
                height={600}
                loading="lazy"
                className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
            />

            {/* Gradient overlay on hover */}
            <div className="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100" />

            {/* Caption bar on hover */}
            <div className="absolute right-4 bottom-4 left-4 z-20 flex translate-y-3 items-center gap-2.5 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                <div
                    className="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl shadow-lg"
                    style={{ backgroundColor: `rgba(${glowColor}, 0.85)` }}
                >
                    <Camera className="h-4 w-4 text-white" />
                </div>
                <p className="line-clamp-1 text-sm font-semibold text-white drop-shadow-lg">
                    {image.caption}
                </p>
            </div>
        </div>
    );
}

/* ────────────────── main section ────────────────── */

export function GallerySection() {
    const containerRef = useRef<HTMLDivElement>(null);
    const colors = useImageColors(galleryImages);

    // Duplicate logic for seamless marquee
    const marqueeRows = [
        {
            items: [...galleryImages, ...galleryImages, ...galleryImages],
            direction: 'marquee-left',
        },
        {
            items: [...galleryImages]
                .reverse()
                .concat(
                    [...galleryImages].reverse(),
                    [...galleryImages].reverse(),
                ),
            direction: 'marquee-right',
        },
    ];

    // Card colors needs to match the total number of cards in the container to properly work with ContentAwareSpotlight
    // Or we just rely on nearestColor working correctly if we map it properly.
    // Wait, the ContentAwareSpotlight maps 'cardColors[i]' by DOM Node list index.
    // So we need to provide a single flattened array of all colors for all duplicated items.

    // Build the mapped colors array
    const row1Colors = [...colors, ...colors, ...colors];
    const revColors = [...colors].reverse();
    const row2Colors = [...revColors, ...revColors, ...revColors];
    const allColors = [...row1Colors, ...row2Colors];

    return (
        <section
            id="gallery"
            className="relative overflow-hidden bg-white py-10 lg:py-16"
        >
            {/* Per-card content-aware border glow & Marquee animations */}
            <style>{`
                .gallery-bento-card {
                    --glow-x: 50%;
                    --glow-y: 50%;
                    --glow-intensity: 0;
                }
                .gallery-bento-card::after {
                    content: '';
                    position: absolute;
                    inset: 0;
                    padding: 2px;
                    background: radial-gradient(
                        200px circle at var(--glow-x) var(--glow-y),
                        rgba(var(--card-glow), calc(var(--glow-intensity) * 0.6)) 0%,
                        rgba(var(--card-glow), calc(var(--glow-intensity) * 0.2)) 35%,
                        transparent 65%
                    );
                    border-radius: inherit;
                    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                    -webkit-mask-composite: xor;
                    mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                    mask-composite: exclude;
                    pointer-events: none;
                    z-index: 10;
                }
                .gallery-bento-card:hover {
                    box-shadow:
                        0 8px 30px rgba(var(--card-glow), 0.15),
                        0 0 40px rgba(var(--card-glow), 0.05);
                }
                
                .marquee-row {
                    display: flex;
                    gap: 1.5rem;
                    width: max-content;
                }
                
                .marquee-left {
                    animation: scroll-left 50s linear infinite;
                }
                
                .marquee-right {
                    animation: scroll-right 50s linear infinite;
                }
                
                /* Pause on hover */
                .marquee-row:hover {
                    animation-play-state: paused;
                }

                @keyframes scroll-left {
                    from { transform: translateX(0); }
                    to { transform: translateX(calc(-33.333% - 0.5rem)); }
                }

                @keyframes scroll-right {
                    from { transform: translateX(calc(-33.333% - 0.5rem)); }
                    to { transform: translateX(0); }
                }
            `}</style>

            <ContentAwareSpotlight
                gridRef={containerRef}
                cardColors={allColors}
            />

            <div className="relative z-10 mx-auto max-w-[1920px]">
                <div className="mx-auto mb-8 flex max-w-[1340px] items-center gap-3 px-4 md:px-6 lg:px-8">
                    <span className="h-12 w-1.5 rounded-full bg-gradient-to-b from-[oklch(0.725_0.175_55)] to-[oklch(0.60_0.175_55)]" />
                    <div>
                        <h2 className="font-display text-4xl font-bold text-[oklch(0.15_0.15_252)] lg:text-5xl">
                            Gallery
                        </h2>
                        <p className="mt-1 text-sm text-[oklch(0.35_0.10_252)]">
                            A glimpse into life at VCET
                        </p>
                    </div>
                </div>

                <div
                    ref={containerRef}
                    className="gallery-container relative flex w-full flex-col gap-4 overflow-hidden pt-2 pb-8 select-none"
                >
                    {marqueeRows.map((row, rowIndex) => (
                        <div
                            key={rowIndex}
                            className={`marquee-row ${row.direction}`}
                        >
                            {row.items.map((image, index) => {
                                // For accurate color matching we offset index based on which row this is
                                const itemIndex =
                                    rowIndex === 0
                                        ? index
                                        : row1Colors.length + index;
                                return (
                                    <GalleryCard
                                        key={index}
                                        image={image}
                                        glowColor={allColors[itemIndex]}
                                    />
                                );
                            })}
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
