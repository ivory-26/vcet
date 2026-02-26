import { TrendingUp } from 'lucide-react';
import CountUp from '@/components/CountUp';
import { placements } from '@/components/welcome/data';
import placementPhoto from '../../../../images/popup/1cr-placement.jpeg';

function parsePlacementValue(value: string): { num: number; suffix: string } {
    const match = value.match(/^(\d+)(.*)/);
    if (match) {
        return { num: parseInt(match[1], 10), suffix: match[2] };
    }
    return { num: 0, suffix: value };
}

export function PlacementsSection() {
    return (
        <section
            id="placements"
            className="noise-overlay relative overflow-hidden bg-white py-16 lg:py-20"
        >
            <div className="relative z-10 mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Section header */}
                <div className="mb-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                    <div>
                        <div className="mb-3 flex items-center gap-2">
                            <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(0.725_0.175_55)] to-[oklch(0.60_0.175_55)]" />
                            <h2 className="font-display text-4xl font-bold text-[oklch(0.15_0.15_252)] lg:text-5xl">
                                Placements
                            </h2>
                        </div>
                        <p className="max-w-lg text-sm leading-relaxed text-[oklch(0.35_0.10_252)]">
                            Consistently strong placement records year after
                            year, with our graduates securing positions at
                            leading companies worldwide.
                        </p>
                    </div>
                    <div className="flex items-center gap-2 rounded-xl bg-[oklch(0.725_0.175_55)] px-4 py-2.5">
                        <TrendingUp className="h-4 w-4 text-[oklch(0.284_0.074_55)]" />
                        <span className="text-sm font-semibold text-[oklch(0.284_0.074_55)]">
                            2000+ Students Placed
                        </span>
                    </div>
                </div>

                {/* 1Cr Placement Photo */}
                <div className="mb-8 overflow-hidden rounded-2xl shadow-xl">
                    <img
                        src={placementPhoto}
                        alt="1 Crore Placement Achievement"
                        className="w-full object-cover"
                    />
                </div>

                {/* Stats grid */}
                <div className="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-8 lg:gap-0">
                    {placements.map((placement, index) => {
                        const { num, suffix } = parsePlacementValue(
                            placement.value,
                        );
                        return (
                            <div
                                key={index}
                                className="group relative flex flex-col items-center gap-2 rounded-2xl border border-[oklch(0.725_0.175_55)]/20 bg-white/60 px-3 py-6 transition-all hover:border-[oklch(0.725_0.175_55)]/40 hover:bg-white/80 lg:rounded-none lg:first:rounded-l-2xl lg:last:rounded-r-2xl"
                            >
                                <span className="font-display text-4xl font-bold text-[oklch(0.725_0.175_55)] lg:text-5xl">
                                    <CountUp
                                        to={num}
                                        duration={2 + index * 0.15}
                                        separator=","
                                    />
                                    {suffix}
                                </span>
                                <div className="h-px w-8 bg-gradient-to-r from-transparent via-[oklch(0.725_0.175_55)]/40 to-transparent" />
                                <p className="text-xs font-medium tracking-wider text-[oklch(0.284_0.074_55)] uppercase">
                                    {placement.year}
                                </p>
                            </div>
                        );
                    })}
                </div>
            </div>

            {/* Decorative glow */}
            <div className="pointer-events-none absolute top-0 left-1/2 h-[300px] w-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[oklch(0.725_0.175_55)]/5 blur-[120px]" />
        </section>
    );
}
