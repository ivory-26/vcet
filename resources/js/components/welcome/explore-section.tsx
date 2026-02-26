import { CalendarDays, ExternalLink, GraduationCap, Play } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { exploreTags } from '@/components/welcome/data';

type ExploreTag = { label: string; image: string };

function ExploreCard({
    tag,
    tall = false,
}: {
    tag: ExploreTag;
    tall?: boolean;
}) {
    return (
        <button
            key={tag.label}
            type="button"
            className="group relative overflow-hidden rounded-2xl border border-[oklch(0.579_0.191_252)]/20 text-left shadow-md transition-all duration-300 hover:border-[oklch(0.725_0.175_55)]/50 hover:shadow-xl hover:shadow-[oklch(0.725_0.175_55)]/15"
            onPointerMove={(e) => {
                const rect = e.currentTarget.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width) * 100;
                const y = ((e.clientY - rect.top) / rect.height) * 100;
                e.currentTarget.style.setProperty('--glow-x', `${x}%`);
                e.currentTarget.style.setProperty('--glow-y', `${y}%`);
            }}
        >
            <img
                src={tag.image}
                alt={tag.label}
                className={`w-full object-cover transition-transform duration-500 group-hover:scale-110 ${tall ? 'h-[170px]' : 'h-[120px]'}`}
            />
            {/* Dark overlay */}
            <div className="absolute inset-0 bg-linear-to-t from-[oklch(10%_0.12_252)]/80 via-[oklch(10%_0.12_252)]/30 to-transparent" />
            {/* Mouse-tracking glow */}
            <div
                className="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                style={{
                    background:
                        'radial-gradient(circle 80px at var(--glow-x, 50%) var(--glow-y, 50%), oklch(0.725_0.175_55 / 0.55), transparent 70%)',
                }}
            />
            {/* Label */}
            <div className="absolute right-0 bottom-0 left-0 p-3">
                <span className="text-xs font-bold tracking-wide text-white drop-shadow-sm md:text-[13px]">
                    {tag.label}
                </span>
            </div>
        </button>
    );
}

export function ExploreSection() {
    const [tab, setTab] = useState<'video' | 'erp' | 'convocation'>('video');
    const tabs = [
        { value: 'video', label: 'Video Tour', icon: Play },
        { value: 'erp', label: 'ERP Portal', icon: CalendarDays },
        { value: 'convocation', label: 'Convocation', icon: GraduationCap },
    ] as const;

    return (
        <section
            id="explore"
            className="relative overflow-hidden bg-white py-16 lg:py-20"
        >
            <div className="relative z-10 mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Header with tabs */}
                <div className="mb-10 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                    <div className="flex items-center gap-2">
                        <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(0.725_0.175_55)] to-[oklch(0.60_0.175_55)]" />
                        <h2 className="font-display text-4xl font-bold text-[oklch(0.15_0.15_252)] lg:text-5xl">
                            Explore Us
                        </h2>
                    </div>
                    <div className="flex gap-1 rounded-2xl border border-[oklch(0.579_0.191_252)]/20 bg-white/50 p-1.5 backdrop-blur-sm">
                        {tabs.map((item) => (
                            <Button
                                key={item.value}
                                type="button"
                                variant="ghost"
                                onClick={() => setTab(item.value)}
                                className={`group h-11 gap-2 rounded-xl px-5 text-sm font-semibold transition-all ${
                                    tab === item.value
                                        ? 'bg-[oklch(0.725_0.175_55)] text-[oklch(0.15_0.15_55)] shadow-lg shadow-[oklch(0.725_0.175_55)]/25 hover:bg-[oklch(0.725_0.175_55)]'
                                        : 'text-[oklch(0.3_0.12_252)] hover:bg-[oklch(0.579_0.191_252)]/10 hover:text-[oklch(0.15_0.15_252)]'
                                }`}
                            >
                                <item.icon className="h-4 w-4" />
                                {item.label}
                            </Button>
                        ))}
                    </div>
                </div>

                {/* Tab content */}
                {tab === 'video' && (
                    <div className="animate-fadeInUp flex flex-col gap-5">
                        {/* ── Top Row: Video (left) + 4 cards (right) ── */}
                        <div className="grid gap-5 lg:grid-cols-[1.15fr_1fr]">
                            {/* Video player — unchanged size */}
                            <article className="group relative overflow-hidden rounded-3xl border border-[oklch(0.579_0.191_252)]/20 shadow-2xl shadow-[oklch(0.579_0.191_252)]/10">
                                <img
                                    src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=900&h=540&fit=crop"
                                    alt="VCET campus video tour"
                                    width={900}
                                    height={540}
                                    className="h-[360px] w-full object-cover transition-transform duration-700 group-hover:scale-105"
                                />
                                <div className="absolute inset-0 bg-linear-to-t from-[oklch(20%_0.12_252)]/80 via-transparent to-[oklch(20%_0.12_252)]/20" />
                                <button
                                    type="button"
                                    aria-label="Play campus video tour"
                                    className="absolute top-1/2 left-1/2 flex h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-[oklch(0.725_0.175_55)] text-[oklch(0.15_0.15_55)] shadow-xl shadow-[oklch(0.725_0.175_55)]/30 transition-transform duration-300 hover:scale-110"
                                >
                                    <Play className="ml-1 h-7 w-7 fill-current" />
                                </button>
                                <div className="absolute right-5 bottom-5 left-5">
                                    <p className="font-display text-lg font-bold text-white">
                                        Campus Video Tour
                                    </p>
                                    <p className="text-sm text-white/60">
                                        Discover our state-of-the-art facilities
                                    </p>
                                </div>
                            </article>

                            {/* Top 4 cards in 2×2 */}
                            <div className="grid grid-cols-2 content-start gap-4">
                                {exploreTags.slice(0, 4).map((tag) => (
                                    <ExploreCard
                                        key={tag.label}
                                        tag={tag}
                                        tall
                                    />
                                ))}
                            </div>
                        </div>

                        {/* ── Bottom Row: 4 cards full width ── */}
                        <div className="grid grid-cols-2 gap-4 lg:grid-cols-4">
                            {exploreTags.slice(4).map((tag) => (
                                <ExploreCard key={tag.label} tag={tag} tall />
                            ))}
                        </div>
                    </div>
                )}

                {tab === 'erp' && (
                    <div className="animate-fadeInUp grid gap-3 md:grid-cols-2 lg:grid-cols-3">
                        {[
                            'Student ERP Login',
                            'Faculty ERP Login',
                            'Attendance Dashboard',
                            'Exam Cell Portal',
                            'Result Processing',
                            'Academic Calendar',
                        ].map((item) => (
                            <a
                                key={item}
                                href="#"
                                className="card-lift flex items-center justify-between rounded-2xl border border-[oklch(0.579_0.191_252)]/20 bg-white/60 px-5 py-4 text-sm font-semibold text-[oklch(0.2_0.12_252)] backdrop-blur-sm transition-all hover:border-[oklch(0.725_0.175_55)]/30 hover:bg-white/80 hover:text-[oklch(0.725_0.175_55)]"
                            >
                                {item}
                                <ExternalLink className="h-4 w-4 opacity-50" />
                            </a>
                        ))}
                    </div>
                )}

                {tab === 'convocation' && (
                    <div className="animate-fadeInUp grid gap-5 md:grid-cols-2">
                        <div className="flex flex-col justify-center rounded-3xl border border-[oklch(0.579_0.191_252)]/20 bg-white/60 p-8 backdrop-blur-sm">
                            <h3 className="mb-4 font-display text-xl font-bold text-[oklch(0.15_0.15_252)]">
                                Convocation Highlights
                            </h3>
                            <ul className="space-y-3">
                                {[
                                    'Degree distribution for UG and PG students.',
                                    'Industry keynote and alumni excellence awards.',
                                    'Academic topper recognition and medal ceremony.',
                                    'Parent and student facilitation desk support.',
                                ].map((item) => (
                                    <li
                                        key={item}
                                        className="flex items-start gap-2.5 text-sm text-[oklch(0.3_0.12_252)]"
                                    >
                                        <span className="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[oklch(0.725_0.175_55)]" />
                                        {item}
                                    </li>
                                ))}
                            </ul>
                        </div>
                        <div className="overflow-hidden rounded-3xl border border-[oklch(0.579_0.191_252)]/20 shadow-2xl">
                            <img
                                src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?w=900&h=560&fit=crop"
                                alt="Convocation ceremony"
                                width={900}
                                height={560}
                                className="h-full w-full object-cover"
                                loading="lazy"
                            />
                        </div>
                    </div>
                )}
            </div>

            {/* Decorative elements */}
            <div className="pointer-events-none absolute -right-24 -bottom-24 h-[400px] w-[400px] rounded-full bg-[oklch(0.725_0.175_55)]/[0.04] blur-[100px]" />
            <div className="pointer-events-none absolute -top-32 -left-32 h-[350px] w-[350px] rounded-full bg-[oklch(50%_0.15_252)]/10 blur-[80px]" />
        </section>
    );
}
