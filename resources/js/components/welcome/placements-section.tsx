import { TrendingUp } from 'lucide-react';
import CountUp from '@/components/CountUp';
import { placements } from '@/components/welcome/data';

function parsePlacementValue(value: string): { num: number; suffix: string } {
    const match = value.match(/^(\d+)(.*)/);
    if (match) {
        return { num: parseInt(match[1], 10), suffix: match[2] };
    }
    return { num: 0, suffix: value };
}

export function PlacementsSection() {
    return (
        <section id="placements" className="noise-overlay relative overflow-hidden bg-gradient-to-br from-[oklch(20%_0.12_265)] via-[oklch(25%_0.15_265)] to-[oklch(22%_0.13_270)] py-16 lg:py-20">
            <div className="relative z-10 mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Section header */}
                <div className="mb-10 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                    <div>
                        <div className="mb-3 flex items-center gap-2">
                            <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(85.2%_0.199_91.936)] to-[oklch(75%_0.18_92)]" />
                            <h2 className="font-display text-4xl font-bold text-white lg:text-5xl">Placements</h2>
                        </div>
                        <p className="max-w-lg text-sm leading-relaxed text-white/50">
                            Consistently strong placement records year after year, with our graduates securing positions at leading companies worldwide.
                        </p>
                    </div>
                    <div className="flex items-center gap-2 rounded-xl border border-[oklch(85.2%_0.199_91.936)]/20 bg-[oklch(85.2%_0.199_91.936)]/8 px-4 py-2.5">
                        <TrendingUp className="h-4 w-4 text-[oklch(85.2%_0.199_91.936)]" />
                        <span className="text-sm font-semibold text-[oklch(85.2%_0.199_91.936)]">2000+ Students Placed</span>
                    </div>
                </div>

                {/* Stats grid */}
                <div className="grid grid-cols-2 gap-3 md:grid-cols-4 lg:grid-cols-8 lg:gap-0">
                    {placements.map((placement, index) => {
                        const { num, suffix } = parsePlacementValue(placement.value);
                        return (
                            <div
                                key={index}
                                className="group relative flex flex-col items-center gap-2 rounded-2xl border border-white/[0.06] bg-white/[0.03] px-3 py-6 transition-all hover:border-[oklch(85.2%_0.199_91.936)]/20 hover:bg-[oklch(85.2%_0.199_91.936)]/5 lg:rounded-none lg:first:rounded-l-2xl lg:last:rounded-r-2xl"
                            >
                                <span className="stat-shimmer font-display text-4xl font-bold lg:text-5xl">
                                    <CountUp
                                        to={num}
                                        duration={2 + index * 0.15}
                                        separator=","
                                    />
                                    {suffix}
                                </span>
                                <div className="h-px w-8 bg-gradient-to-r from-transparent via-[oklch(85.2%_0.199_91.936)]/40 to-transparent" />
                                <p className="text-xs font-medium tracking-wider text-white/45 uppercase">{placement.year}</p>
                            </div>
                        );
                    })}
                </div>
            </div>

            {/* Decorative glow */}
            <div className="pointer-events-none absolute top-0 left-1/2 h-[300px] w-[600px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[oklch(85.2%_0.199_91.936)]/5 blur-[120px]" />


        </section>
    );
}
