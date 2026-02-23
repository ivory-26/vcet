export function ProgressiveBlur({
    className = "",
    direction = "top",
}: {
    className?: string;
    direction?: "top" | "bottom" | "top-to-bottom" | "bottom-to-top" | "center";
}) {
    const isBottomStrong = direction === "bottom" || direction === "top-to-bottom";
    const isCenter = direction === "center";

    return (
        <div className={`pointer-events-none absolute inset-0 z-20 w-full ${className}`}>
            {isCenter ? (
                <>
                    {/* Strong blur in the center, transparent at top and bottom */}
                    <div className="absolute inset-0 backdrop-blur-[2px] [mask-image:linear-gradient(to_bottom,transparent_0%,black_15%,black_85%,transparent_100%)]" />
                    <div className="absolute inset-0 backdrop-blur-[4px] [mask-image:linear-gradient(to_bottom,transparent_15%,black_30%,black_70%,transparent_85%)]" />
                    <div className="absolute inset-0 backdrop-blur-[8px] [mask-image:linear-gradient(to_bottom,transparent_30%,black_40%,black_60%,transparent_70%)]" />
                    <div className="absolute inset-0 backdrop-blur-[16px] [mask-image:linear-gradient(to_bottom,transparent_40%,black_45%,black_55%,transparent_60%)]" />
                    <div className="absolute inset-0 backdrop-blur-[24px] [mask-image:linear-gradient(to_bottom,transparent_45%,black_48%,black_52%,transparent_55%)]" />
                    <div className="absolute inset-0 backdrop-blur-[32px] [mask-image:linear-gradient(to_bottom,transparent_48%,black_50%,black_50%,transparent_52%)]" />
                </>
            ) : isBottomStrong ? (
                <>
                    {/* Top to bottom (strong blur at bottom) */}
                    <div className="absolute inset-0 backdrop-blur-[2px] [mask-image:linear-gradient(to_bottom,transparent_0%,black_20%,black_30%,transparent_50%)]" />
                    <div className="absolute inset-0 backdrop-blur-[4px] [mask-image:linear-gradient(to_bottom,transparent_20%,black_40%,black_50%,transparent_70%)]" />
                    <div className="absolute inset-0 backdrop-blur-[8px] [mask-image:linear-gradient(to_bottom,transparent_40%,black_60%,black_70%,transparent_90%)]" />
                    <div className="absolute inset-0 backdrop-blur-[16px] [mask-image:linear-gradient(to_bottom,transparent_60%,black_80%,black_100%)]" />
                    <div className="absolute inset-0 backdrop-blur-[24px] [mask-image:linear-gradient(to_bottom,transparent_80%,black_100%)]" />
                </>
            ) : (
                <>
                    {/* Bottom to top (strong blur at top) */}
                    <div className="absolute inset-0 backdrop-blur-[2px] [mask-image:linear-gradient(to_top,transparent_0%,black_20%,black_30%,transparent_50%)]" />
                    <div className="absolute inset-0 backdrop-blur-[4px] [mask-image:linear-gradient(to_top,transparent_20%,black_40%,black_50%,transparent_70%)]" />
                    <div className="absolute inset-0 backdrop-blur-[8px] [mask-image:linear-gradient(to_top,transparent_40%,black_60%,black_70%,transparent_90%)]" />
                    <div className="absolute inset-0 backdrop-blur-[16px] [mask-image:linear-gradient(to_top,transparent_60%,black_80%,black_100%)]" />
                    <div className="absolute inset-0 backdrop-blur-[24px] [mask-image:linear-gradient(to_top,transparent_80%,black_100%)]" />
                </>
            )}
        </div>
    );
}
