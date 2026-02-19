import { ChevronLeft, ChevronRight } from 'lucide-react';
import { useEffect, useState } from 'react';
import { Button } from '@/components/ui/button';
import { EventsCard } from '@/components/welcome/events-card';
import { NoticeCard } from '@/components/welcome/notice-card';

export function HeroSection() {
    const slides = [
        'https://images.unsplash.com/photo-1562774053-701939374585?w=1280&h=760&fit=crop',
        'https://images.unsplash.com/photo-1523050854058-8df90110c476?w=1280&h=760&fit=crop',
        'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=1280&h=760&fit=crop',
    ];
    const [active, setActive] = useState(0);

    useEffect(() => {
        const timer = setInterval(() => {
            setActive((value) => (value + 1) % slides.length);
        }, 5000);

        return () => clearInterval(timer);
    }, [slides.length]);

    return (
        <section className="bg-white">
            <div className="mx-auto grid max-w-[1280px] gap-3 px-3 py-4 md:px-6 lg:grid-cols-[1.45fr_0.9fr] lg:px-8">
                <div className="relative min-h-[260px] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 md:min-h-[360px] lg:min-h-[420px]">
                    {slides.map((slide, index) => (
                        <img
                            key={slide}
                            src={slide}
                            alt={`VCET campus slide ${index + 1}`}
                            width={1280}
                            height={760}
                            className="absolute inset-0 h-full w-full object-cover transition-opacity duration-700"
                            style={{ opacity: active === index ? 1 : 0 }}
                            loading={index === 0 ? 'eager' : 'lazy'}
                        />
                    ))}
                    <div className="absolute inset-0 bg-gradient-to-t from-[oklch(37.9%_0.146_265.522)]/35 to-transparent" />

                    <Button
                        variant="secondary"
                        size="icon"
                        onClick={() => setActive((value) => (value - 1 + slides.length) % slides.length)}
                        className="absolute top-1/2 left-3 -translate-y-1/2 rounded-full bg-white/90 text-slate-700 hover:bg-white"
                        aria-label="Previous slide"
                    >
                        <ChevronLeft className="h-4 w-4" />
                    </Button>
                    <Button
                        variant="secondary"
                        size="icon"
                        onClick={() => setActive((value) => (value + 1) % slides.length)}
                        className="absolute top-1/2 right-3 -translate-y-1/2 rounded-full bg-white/90 text-slate-700 hover:bg-white"
                        aria-label="Next slide"
                    >
                        <ChevronRight className="h-4 w-4" />
                    </Button>

                    <div className="absolute right-3 bottom-3 left-3 flex gap-2">
                        {slides.map((_, index) => (
                            <button
                                key={index}
                                type="button"
                                onClick={() => setActive(index)}
                                className={`h-1.5 rounded-full transition-[width] ${
                                    active === index ? 'w-9 bg-[oklch(85.2%_0.199_91.936)]' : 'w-4 bg-white/60'
                                }`}
                                aria-label={`Go to slide ${index + 1}`}
                            />
                        ))}
                    </div>
                </div>

                <div className="grid gap-3 md:grid-cols-2 lg:grid-cols-1">
                    <NoticeCard />
                    <EventsCard />
                </div>
            </div>
        </section>
    );
}
