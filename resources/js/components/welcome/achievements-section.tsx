import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useRef } from 'react';
import { Button } from '@/components/ui/button';
import { achievements } from '@/components/welcome/data';

export function AchievementsSection() {
    const scrollRef = useRef<HTMLDivElement>(null);

    return (
        <section id="achievements" className="bg-white py-12">
            <div className="mx-auto max-w-[1280px] px-4 md:px-6 lg:px-8">
                <h2 className="mb-8 flex items-center gap-3 text-4xl font-semibold text-[oklch(37.9%_0.146_265.522)]">
                    <span className="h-8 w-1 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                    Remarkable Achievements
                </h2>

                <div className="relative">
                    <Button
                        type="button"
                        size="icon"
                        variant="outline"
                        className="absolute top-1/2 -left-3 z-10 -translate-y-1/2 rounded-full"
                        onClick={() => scrollRef.current?.scrollBy({ left: -320, behavior: 'smooth' })}
                        aria-label="Scroll achievements left"
                    >
                        <ChevronLeft className="h-4 w-4" />
                    </Button>
                    <div ref={scrollRef} className="scrollbar-hide flex gap-3 overflow-x-auto px-2 pb-4">
                        {achievements.map((achievement, index) => (
                            <article
                                key={index}
                                className="min-w-[228px] overflow-hidden rounded-md border border-slate-200"
                            >
                                <img
                                    src={achievement.image}
                                    alt={achievement.title}
                                    width={480}
                                    height={280}
                                    loading="lazy"
                                    className="h-36 w-full object-cover"
                                />
                                <div className="bg-[oklch(85.2%_0.199_91.936)] px-2.5 py-2 text-xs font-medium text-[oklch(37.9%_0.146_265.522)]">
                                    {achievement.title}
                                </div>
                            </article>
                        ))}
                    </div>
                    <Button
                        type="button"
                        size="icon"
                        variant="outline"
                        className="absolute top-1/2 -right-3 z-10 -translate-y-1/2 rounded-full"
                        onClick={() => scrollRef.current?.scrollBy({ left: 320, behavior: 'smooth' })}
                        aria-label="Scroll achievements right"
                    >
                        <ChevronRight className="h-4 w-4" />
                    </Button>
                </div>
            </div>
        </section>
    );
}
