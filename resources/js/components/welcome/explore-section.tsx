import { CalendarDays, ExternalLink, FlaskConical, GraduationCap, Play } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { exploreTags } from '@/components/welcome/data';

export function ExploreSection() {
    const [tab, setTab] = useState<'video' | 'erp' | 'convocation'>('video');
    const tabs = [
        { value: 'video', label: 'Video Tour', icon: Play },
        { value: 'erp', label: 'ERP Portal', icon: CalendarDays },
        { value: 'convocation', label: 'Convocation', icon: GraduationCap },
    ] as const;

    return (
        <section id="explore" className="relative overflow-hidden bg-white py-16 lg:py-20">
            <div className="relative z-10 mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Header with tabs */}
                <div className="mb-10 flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                    <div className="flex items-center gap-2">
                        <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(0.725_0.175_55)] to-[oklch(0.60_0.175_55)]" />
                        <h2 className="font-display text-4xl font-bold text-[oklch(0.15_0.15_252)] lg:text-5xl">Explore Us</h2>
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
                    <div className="animate-fadeInUp grid gap-5 lg:grid-cols-[1.15fr_1fr]">
                        {/* Video player */}
                        <article className="group relative overflow-hidden rounded-3xl border border-[oklch(0.579_0.191_252)]/20 shadow-2xl shadow-[oklch(0.579_0.191_252)]/10">
                            <img
                                src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=900&h=540&fit=crop"
                                alt="VCET campus video tour"
                                width={900}
                                height={540}
                                className="h-[360px] w-full object-cover transition-transform duration-700 group-hover:scale-105"
                            />
                            <div className="absolute inset-0 bg-gradient-to-t from-[oklch(20%_0.12_252)]/80 via-transparent to-[oklch(20%_0.12_252)]/20" />
                            <button
                                type="button"
                                aria-label="Play campus video tour"
                                className="absolute top-1/2 left-1/2 flex h-16 w-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-[oklch(0.725_0.175_55)] text-[oklch(0.15_0.15_55)] shadow-xl shadow-[oklch(0.725_0.175_55)]/30 transition-transform duration-300 hover:scale-110"
                            >
                                <Play className="ml-1 h-7 w-7 fill-current" />
                            </button>
                            <div className="absolute right-5 bottom-5 left-5">
                                <p className="font-display text-lg font-bold text-white">Campus Video Tour</p>
                                <p className="text-sm text-white/60">Discover our state-of-the-art facilities</p>
                            </div>
                        </article>

                        {/* Explore tags grid */}
                        <div className="grid grid-cols-2 gap-3">
                            {exploreTags.map((tag) => (
                                <button
                                    key={tag}
                                    type="button"
                                    className="group card-lift flex items-center gap-3 rounded-2xl border border-[oklch(0.579_0.191_252)]/20 bg-white/60 px-5 py-4 text-left backdrop-blur-sm transition-all hover:border-[oklch(85.2%_0.199_91.936)]/30 hover:bg-white/80"
                                >
                                    <div className="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[oklch(0.725_0.175_55)]/15">
                                        <FlaskConical className="h-4 w-4 text-[oklch(0.725_0.175_55)]" />
                                    </div>
                                    <span className="text-sm font-semibold text-[oklch(0.2_0.12_252)] transition group-hover:text-[oklch(0.725_0.175_55)]">
                                        {tag}
                                    </span>
                                </button>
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
                            <h3 className="font-display mb-4 text-xl font-bold text-[oklch(0.15_0.15_252)]">Convocation Highlights</h3>
                            <ul className="space-y-3">
                                {[
                                    'Degree distribution for UG and PG students.',
                                    'Industry keynote and alumni excellence awards.',
                                    'Academic topper recognition and medal ceremony.',
                                    'Parent and student facilitation desk support.',
                                ].map((item) => (
                                    <li key={item} className="flex items-start gap-2.5 text-sm text-[oklch(0.3_0.12_252)]">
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
