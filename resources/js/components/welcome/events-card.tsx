import { ArrowRight, CalendarDays } from 'lucide-react';
import { useEffect, useRef } from 'react';
import { events } from '@/components/welcome/data';

export function EventsCard() {
    const scrollRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const node = scrollRef.current;
        if (!node) return;

        const timer = setInterval(() => {
            if (node.scrollTop + node.clientHeight >= node.scrollHeight) {
                node.scrollTop = 0;
            } else {
                node.scrollTop += 1;
            }
        }, 50);

        return () => clearInterval(timer);
    }, []);

    return (
        <div className="flex h-full flex-col overflow-hidden rounded-2xl border border-white/15 shadow-2xl">
            <div className="flex items-center gap-2.5 border-b border-white/10 px-5 py-3.5">
                <div className="flex h-7 w-7 items-center justify-center rounded-full bg-[oklch(85.2%_0.199_91.936)]/20">
                    <CalendarDays
                        className="h-3.5 w-3.5 text-[oklch(85.2%_0.199_91.936)]"
                        aria-hidden="true"
                    />
                </div>
                <h3 className="font-display text-[15px] font-bold">
                    <mark className="rounded-sm bg-[oklch(85.2%_0.199_91.936)]/30 px-1.5 py-0.5 text-white">
                        Upcoming Events
                    </mark>
                </h3>
            </div>
            <div
                ref={scrollRef}
                className="scrollbar-thin h-[320px] flex-1 space-y-1.5 overflow-y-auto p-3 lg:h-[380px]"
            >
                {events.map((event, index) => (
                    <a
                        key={index}
                        href="#"
                        className="group flex items-start gap-3.5 rounded-xl border border-white/10 bg-white/[0.07] px-3 py-3 backdrop-blur-md transition-all hover:border-white/25 hover:bg-white/15"
                    >
                        <div className="relative min-w-[56px] overflow-hidden rounded-xl border border-[oklch(85.2%_0.199_91.936)]/30 p-1.5 text-center">
                            <p className="font-display text-lg leading-none font-bold text-[oklch(85.2%_0.199_91.936)]">
                                {event.day}
                            </p>
                            <p className="mt-0.5 text-[10px] font-medium tracking-wider text-white/70 uppercase">
                                {event.month}
                            </p>
                            <div className="mt-1 rounded-md bg-[oklch(85.2%_0.199_91.936)] px-1.5 py-0.5">
                                <p className="text-[10px] font-extrabold text-[oklch(30%_0.14_265)]">
                                    {event.year}
                                </p>
                            </div>
                        </div>
                        <p className="pt-1 text-[13px] leading-relaxed text-white/80 transition group-hover:text-white">
                            {event.title}
                        </p>
                    </a>
                ))}
            </div>
            <div className="mt-auto border-t border-white/10 px-5 py-3">
                <a
                    href="#"
                    className="group inline-flex items-center gap-1.5 text-xs font-bold tracking-wide text-[oklch(85.2%_0.199_91.936)] uppercase transition hover:text-[oklch(92%_0.15_92)]"
                >
                    View All Upcoming Events
                    <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                </a>
            </div>
        </div>
    );
}
