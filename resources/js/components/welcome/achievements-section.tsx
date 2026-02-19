import { useEffect, useState } from 'react';
import CircularGallery from '@/components/CircularGallery';
import { achievements } from '@/components/welcome/data';

/* ── Generate text-over-image card as canvas data-URL ── */

const W = 800;
const H = 600;
const PAD = 50;
const MAX_LINES = 3;
const GOLD = '#d4a843';

function wrapText(ctx: CanvasRenderingContext2D, text: string, maxWidth: number): string[] {
    const words = text.split(' ');
    const lines: string[] = [];
    let current = '';

    for (const word of words) {
        const test = current ? `${current} ${word}` : word;
        if (ctx.measureText(test).width > maxWidth && current) {
            lines.push(current);
            current = word;
        } else {
            current = test;
        }
    }
    if (current) {
        lines.push(current);
    }
    return lines;
}

function truncateLines(lines: string[], max: number): string[] {
    if (lines.length <= max) {
        return lines;
    }
    const truncated = lines.slice(0, max);
    truncated[max - 1] = truncated[max - 1].replace(/\s*\S*$/, '…');
    return truncated;
}

function loadImage(src: string): Promise<HTMLImageElement> {
    return new Promise((resolve, reject) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => resolve(img);
        img.onerror = reject;
        img.src = src;
    });
}

async function createCardURL(title: string, imageSrc: string): Promise<string> {
    const canvas = document.createElement('canvas');
    canvas.width = W;
    canvas.height = H;
    const ctx = canvas.getContext('2d');
    if (!ctx) {
        return '';
    }

    // Draw background image cover-fit
    try {
        const img = await loadImage(imageSrc);
        const imgRatio = img.width / img.height;
        const canvasRatio = W / H;
        let sx = 0, sy = 0, sw = img.width, sh = img.height;
        if (imgRatio > canvasRatio) {
            sw = img.height * canvasRatio;
            sx = (img.width - sw) / 2;
        } else {
            sh = img.width / canvasRatio;
            sy = (img.height - sh) / 2;
        }
        ctx.drawImage(img, sx, sy, sw, sh, 0, 0, W, H);
    } catch {
        // Fallback solid navy if image fails
        ctx.fillStyle = '#0d0d2b';
        ctx.fillRect(0, 0, W, H);
    }

    // Overlay: light at top (image visible), darker at bottom (text area)
    const overlay = ctx.createLinearGradient(0, 0, 0, H);
    overlay.addColorStop(0, 'rgba(10, 10, 35, 0.15)');
    overlay.addColorStop(0.35, 'rgba(10, 10, 35, 0.25)');
    overlay.addColorStop(0.55, 'rgba(10, 10, 35, 0.55)');
    overlay.addColorStop(0.75, 'rgba(10, 10, 35, 0.78)');
    overlay.addColorStop(1, 'rgba(10, 10, 35, 0.92)');
    ctx.fillStyle = overlay;
    ctx.fillRect(0, 0, W, H);

    // Gold accent line above text area
    const barX = W / 2;
    const barGrad = ctx.createLinearGradient(barX - 100, 0, barX + 100, 0);
    barGrad.addColorStop(0, 'rgba(212, 168, 67, 0)');
    barGrad.addColorStop(0.3, GOLD);
    barGrad.addColorStop(0.7, GOLD);
    barGrad.addColorStop(1, 'rgba(212, 168, 67, 0)');
    ctx.fillStyle = barGrad;
    ctx.fillRect(barX - 100, H - 100, 200, 3);

    // Title text — centred, smaller, bold, well-padded
    const fontSize = 34;
    const lineHeight = 46;
    const textPad = 80; // generous horizontal padding
    ctx.font = `bold ${fontSize}px "Outfit", sans-serif`;
    ctx.fillStyle = '#ffffff';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    const maxTextW = W - textPad * 2;
    const rawLines = wrapText(ctx, title, maxTextW);
    const lines = truncateLines(rawLines, MAX_LINES);

    const textBlockH = lines.length * lineHeight;
    const centerY = H - 55 - textBlockH / 2; // bottom-biased centre

    // Text shadow for legibility over image
    ctx.shadowColor = 'rgba(0, 0, 0, 0.9)';
    ctx.shadowBlur = 16;
    ctx.shadowOffsetX = 0;
    ctx.shadowOffsetY = 3;

    lines.forEach((line, i) => {
        const y = centerY - textBlockH / 2 + lineHeight * i + lineHeight / 2;
        ctx.fillText(line, W / 2, y);
    });

    // Reset shadow
    ctx.shadowColor = 'transparent';
    ctx.shadowBlur = 0;

    return canvas.toDataURL('image/png');
}

/* ── Hook: build card data-URLs once on mount ── */

function useTextCards() {
    const [items, setItems] = useState<{ image: string; text: string }[]>([]);

    useEffect(() => {
        let cancelled = false;
        Promise.all(
            achievements.map((a) => createCardURL(a.title, a.image)),
        ).then((urls) => {
            if (!cancelled) {
                setItems(urls.map((url) => ({ image: url, text: '' })));
            }
        });
        return () => {
            cancelled = true;
        };
    }, []);

    return items;
}

/* ── Section ── */

export function AchievementsSection() {
    const galleryItems = useTextCards();

    if (galleryItems.length === 0) {
        return null;
    }

    return (
        <section id="achievements" className="relative overflow-hidden bg-[oklch(97%_0.005_265)] py-16 lg:py-24">
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Header */}
                <div className="mb-6 flex items-center gap-2">
                    <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(85.2%_0.199_91.936)] to-[oklch(75%_0.18_92)]" />
                    <div>
                        <h2 className="font-display text-4xl font-bold text-[oklch(37.9%_0.146_265.522)] lg:text-5xl">
                            Remarkable Achievements
                        </h2>
                        <p className="mt-1 text-sm text-slate-500">Celebrating our students' exceptional accomplishments</p>
                    </div>
                </div>
            </div>

            {/* Circular Gallery — full-width canvas */}
            <div className="h-[500px] w-full lg:h-[600px]">
                <CircularGallery
                    items={galleryItems}
                    bend={3}
                    textColor="#d4a843"
                    borderRadius={0.05}
                    font="bold 24px 'Outfit', sans-serif"
                />
            </div>
        </section>
    );
}
