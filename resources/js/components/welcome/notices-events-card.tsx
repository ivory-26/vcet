import { ArrowRight, Bell, CalendarDays, ChevronRight } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { notices, events } from '@/components/welcome/data';

type Tab = 'notices' | 'events';

function AutoScrollList({ children }: { children: React.ReactNode }) {
    const ref = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const node = ref.current;
        if (!node) return;
        const timer = setInterval(() => {
            node.scrollTop += 1;
            // Once we've scrolled past the first copy, silently snap back to top of first copy
            if (node.scrollTop >= node.scrollHeight / 2) {
                node.scrollTop = 0;
            }
        }, 40);
        return () => clearInterval(timer);
    }, []);

    return (
        <div ref={ref} className="scrollbar-thin flex-1 overflow-y-auto">
            {/* Render twice for seamless infinite loop */}
            <div className="space-y-1.5 p-3">{children}</div>
            <div className="space-y-1.5 px-3 pb-3" aria-hidden="true">
                {children}
            </div>
        </div>
    );
}

export function NoticesEventsCard({ onClose }: { onClose?: () => void }) {
    const [activeTab, setActiveTab] = useState<Tab>('notices');

    return (
        <div className="flex h-[560px] w-full flex-col overflow-hidden rounded-2xl border border-white/15 bg-white/10 shadow-2xl backdrop-blur-md">
            {/* ── Tab header ── */}
            <div className="flex shrink-0 items-center gap-1.5 border-b border-white/10 bg-black/20 p-1.5">
                <button
                    type="button"
                    onClick={() => setActiveTab('notices')}
                    className={`flex flex-1 items-center justify-center gap-2 rounded-xl py-3 text-[14px] font-bold tracking-wide transition-all ${activeTab === 'notices' ? 'bg-[oklch(0.725_0.175_55)] text-white shadow-md' : 'text-white/60 hover:bg-white/10 hover:text-white'}`}
                >
                    <Bell className="h-3.5 w-3.5" />
                    Notices
                    {activeTab === 'notices' && (
                        <span className="rounded-full bg-white/20 px-1.5 py-0.5 text-[10px] font-black">
                            {notices.length}
                        </span>
                    )}
                </button>
                <button
                    type="button"
                    onClick={() => setActiveTab('events')}
                    className={`flex flex-1 items-center justify-center gap-2 rounded-xl py-3 text-[14px] font-bold tracking-wide transition-all ${activeTab === 'events' ? 'bg-[oklch(85.2%_0.199_91.936)] text-[oklch(30%_0.14_265)] shadow-md' : 'text-white/60 hover:bg-white/10 hover:text-white'}`}
                >
                    <CalendarDays className="h-3.5 w-3.5" />
                    Events
                </button>
                {onClose && (
                    <button
                        onClick={onClose}
                        type="button"
                        className="flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-full bg-[oklch(0.725_0.175_55)] shadow-md transition-all hover:scale-105 hover:brightness-110"
                        aria-label="Close panel"
                    >
                        <ChevronRight className="h-6 w-6 text-white" />
                    </button>
                )}
            </div>

            {/* ── Content ── */}
            {activeTab === 'notices' ? (
                <AutoScrollList>
                    {notices.map((notice, i) => (
                        <a
                            key={i}
                            href="#"
                            className="group flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.07] px-3.5 py-3.5 backdrop-blur-md transition-all hover:border-white/25 hover:bg-white/15"
                        >
                            <span className="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[oklch(0.725_0.175_55)] transition group-hover:scale-125" />
                            <span className="text-[14px] leading-relaxed text-white/80 group-hover:text-white">
                                {notice}
                            </span>
                        </a>
                    ))}
                </AutoScrollList>
            ) : (
                <AutoScrollList>
                    {events.map((event, i) => (
                        <a
                            key={i}
                            href="#"
                            className="group flex items-start gap-3.5 rounded-xl border border-white/10 bg-white/[0.07] px-3.5 py-3.5 backdrop-blur-md transition-all hover:border-white/25 hover:bg-white/15"
                        >
                            <div className="relative min-w-[56px] overflow-hidden rounded-xl border border-[oklch(85.2%_0.199_91.936)]/30 p-2 text-center">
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
                            <p className="pt-1 text-[14px] leading-relaxed text-white/80 transition group-hover:text-white">
                                {event.title}
                            </p>
                        </a>
                    ))}
                </AutoScrollList>
            )}

            {/* ── Footer ── */}
            <div className="shrink-0 border-t border-white/10 px-5 py-3">
                <a
                    href="#"
                    className="group inline-flex items-center gap-1.5 text-xs font-bold tracking-wide uppercase transition hover:opacity-80"
                    style={{
                        color:
                            activeTab === 'notices'
                                ? 'oklch(0.725 0.175 55)'
                                : 'oklch(85.2% 0.199 91.936)',
                    }}
                >
                    {activeTab === 'notices'
                        ? 'View All Notices'
                        : 'View All Events'}
                    <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                </a>
            </div>
        </div>
    );
}
