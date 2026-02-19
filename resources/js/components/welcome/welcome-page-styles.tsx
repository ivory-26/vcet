export function WelcomePageStyles() {
    return (
        <style>{`
            /* ── Marquee infinite scroll ── */
            @keyframes marqueeMove {
                from { transform: translateX(0); }
                to { transform: translateX(-50%); }
            }
            .marquee-track {
                animation: marqueeMove 32s linear infinite;
            }
            .marquee-track:hover {
                animation-play-state: paused;
            }

            /* ── Subtle float for hero overlay ── */
            @keyframes floatY {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-8px); }
            }
            .animate-float {
                animation: floatY 4s ease-in-out infinite;
            }

            /* ── Ken Burns zoom for hero slides ── */
            @keyframes kenBurns {
                0% { transform: scale(1); }
                100% { transform: scale(1.08); }
            }
            .hero-slide-active {
                animation: kenBurns 8s ease-out forwards;
            }

            /* ── Staggered fade-in reveal ── */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(24px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .animate-fadeInUp {
                animation: fadeInUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            /* ── Slide in from left ── */
            @keyframes slideInLeft {
                from {
                    opacity: 0;
                    transform: translateX(-40px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            .animate-slideInLeft {
                animation: slideInLeft 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            /* ── Pulse glow for badges ── */
            @keyframes pulseGlow {
                0%, 100% { box-shadow: 0 0 0 0 oklch(85.2% 0.199 91.936 / 0.4); }
                50% { box-shadow: 0 0 16px 4px oklch(85.2% 0.199 91.936 / 0.15); }
            }
            .animate-pulseGlow {
                animation: pulseGlow 3s ease-in-out infinite;
            }

            /* ── Counter count-up shimmer ── */
            @keyframes countShimmer {
                0% { background-position: -200% center; }
                100% { background-position: 200% center; }
            }
            .stat-shimmer {
                background: linear-gradient(
                    90deg,
                    oklch(85.2% 0.199 91.936) 0%,
                    oklch(92% 0.15 92) 50%,
                    oklch(85.2% 0.199 91.936) 100%
                );
                background-size: 200% auto;
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                animation: countShimmer 3s linear infinite;
            }

            /* ── Scrollbar hide ── */
            .scrollbar-hide {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }
            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }

            /* ── Custom thin scrollbar ── */
            .scrollbar-thin {
                scrollbar-width: thin;
                scrollbar-color: oklch(85.2% 0.199 91.936 / 0.5) transparent;
            }
            .scrollbar-thin::-webkit-scrollbar {
                width: 4px;
            }
            .scrollbar-thin::-webkit-scrollbar-track {
                background: transparent;
            }
            .scrollbar-thin::-webkit-scrollbar-thumb {
                background-color: oklch(85.2% 0.199 91.936 / 0.5);
                border-radius: 9999px;
            }

            /* ── Noise texture overlay ── */
            .noise-overlay {
                position: relative;
            }
            .noise-overlay::before {
                content: '';
                position: absolute;
                inset: 0;
                opacity: 0.03;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
                pointer-events: none;
                z-index: 1;
            }

            /* ── Glass morphism ── */
            .glass {
                background: rgba(255, 255, 255, 0.85);
                backdrop-filter: blur(16px) saturate(180%);
                -webkit-backdrop-filter: blur(16px) saturate(180%);
            }

            /* ── Card hover lift effect ── */
            .card-lift {
                transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                            box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .card-lift:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px -12px oklch(37.9% 0.146 265.522 / 0.15);
            }

            /* ── Image zoom on hover ── */
            .img-zoom img {
                transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .img-zoom:hover img {
                transform: scale(1.06);
            }

            /* ── Gold underline accent ── */
            .gold-underline {
                position: relative;
                display: inline-block;
            }
            .gold-underline::after {
                content: '';
                position: absolute;
                bottom: -4px;
                left: 0;
                width: 100%;
                height: 3px;
                background: linear-gradient(90deg, oklch(85.2% 0.199 91.936), oklch(85.2% 0.199 91.936 / 0.3));
                border-radius: 2px;
            }

            /* ── Ticker/Mission bar scroll ── */
            @keyframes tickerScroll {
                from { transform: translateX(0); }
                to { transform: translateX(-50%); }
            }
            .ticker-track {
                animation: tickerScroll 20s linear infinite;
            }

            @media (prefers-reduced-motion: reduce) {
                .marquee-track,
                .ticker-track,
                .animate-fadeInUp,
                .animate-slideInLeft,
                .animate-float,
                .hero-slide-active,
                .stat-shimmer,
                .animate-pulseGlow {
                    animation: none !important;
                }
                .card-lift:hover {
                    transform: none;
                }
                .img-zoom:hover img {
                    transform: none;
                }
            }
        `}</style>
    );
}
