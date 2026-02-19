import { Award, ChevronLeft, ChevronRight } from 'lucide-react';
import { useRef } from 'react';
import { Button } from '@/components/ui/button';
import { achievements } from '@/components/welcome/data';

export function AchievementsSection() {
    const scrollRef = useRef<HTMLDivElement>(null);

    const scroll = (direction: 'left' | 'right') => {
        scrollRef.current?.scrollBy({
            left: direction === 'left' ? -340 : 340,
            behavior: 'smooth',
        });
    };

    return (
        <section id="achievements" className="relative overflow-hidden bg-[oklch(97%_0.005_265)] py-16 lg:py-20">
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Header */}
                <div className="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div className="flex items-center gap-2">
                        <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(85.2%_0.199_91.936)] to-[oklch(75%_0.18_92)]" />
                        <div>
                            <h2 className="font-display text-4xl font-bold text-[oklch(37.9%_0.146_265.522)] lg:text-5xl">
                                Remarkable Achievements
                            </h2>
                            <p className="mt-1 text-sm text-slate-500">Celebrating our students' exceptional accomplishments</p>
                        </div>
                    </div>
                    <div className="flex gap-2">
                        <Button
                            type="button"
                            size="icon"
                            variant="outline"
                            className="h-10 w-10 rounded-xl border-slate-200 hover:border-[oklch(85.2%_0.199_91.936)]/40 hover:bg-[oklch(85.2%_0.199_91.936)]/10"
                            onClick={() => scroll('left')}
                            aria-label="Scroll achievements left"
                        >
                            <ChevronLeft className="h-4 w-4" />
                        </Button>
                        <Button
                            type="button"
                            size="icon"
                            variant="outline"
                            className="h-10 w-10 rounded-xl border-slate-200 hover:border-[oklch(85.2%_0.199_91.936)]/40 hover:bg-[oklch(85.2%_0.199_91.936)]/10"
                            onClick={() => scroll('right')}
                            aria-label="Scroll achievements right"
                        >
                            <ChevronRight className="h-4 w-4" />
                        </Button>
                    </div>
                </div>

                {/* Scrollable cards */}
                <div ref={scrollRef} className="scrollbar-hide -mx-1 flex gap-4 overflow-x-auto px-1 pb-4">
                    {achievements.map((achievement, index) => (
                        <article
                            key={index}
                            className="img-zoom card-lift group min-w-[280px] shrink-0 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-lg shadow-slate-100/80 md:min-w-[300px]"
                        >
                            <div className="relative h-44 overflow-hidden">
                                <img
                                    src={achievement.image}
                                    alt={achievement.title}
                                    width={480}
                                    height={280}
                                    loading="lazy"
                                    className="h-full w-full object-cover"
                                />
                                <div className="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent" />
                                <div className="absolute top-3 left-3 flex h-8 w-8 items-center justify-center rounded-lg bg-[oklch(85.2%_0.199_91.936)] shadow-md">
                                    <Award className="h-4 w-4 text-[oklch(30%_0.14_265)]" />
                                </div>
                            </div>
                            <div className="border-t-2 border-[oklch(85.2%_0.199_91.936)] px-4 py-3.5">
                                <p className="text-[13px] leading-relaxed font-semibold text-slate-700">{achievement.title}</p>
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
