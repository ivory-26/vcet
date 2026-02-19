export function WelcomePageStyles() {
    return (
        <style>{`
            @keyframes marqueeMove {
                from { transform: translateX(0); }
                to { transform: translateX(-50%); }
            }

            .marquee-track {
                animation: marqueeMove 26s linear infinite;
            }

            .marquee-track:hover {
                animation-play-state: paused;
            }

            .scrollbar-hide {
                -ms-overflow-style: none;
                scrollbar-width: none;
            }

            .scrollbar-hide::-webkit-scrollbar {
                display: none;
            }

            @media (prefers-reduced-motion: reduce) {
                .marquee-track {
                    animation: none;
                }
            }
        `}</style>
    );
}
