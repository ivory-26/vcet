import { ArrowRight, Bell } from 'lucide-react';
import { useEffect, useRef } from 'react';
import { notices } from '@/components/welcome/data';

export function NoticeCard() {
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
                <div className="flex h-7 w-7 items-center justify-center rounded-full bg-[oklch(0.725_0.175_55)]/20">
                    <Bell
                        className="h-3.5 w-3.5 text-[oklch(0.725_0.175_55)]"
                        aria-hidden="true"
                    />
                </div>
                <h3 className="font-display text-[15px] font-bold">
                    <mark className="rounded-sm bg-[oklch(0.725_0.175_55)]/30 px-1.5 py-0.5 text-white">
                        Notices
                    </mark>
                </h3>
                <span className="ml-auto rounded-full bg-[oklch(0.725_0.175_55)] px-2 py-0.5 text-[10px] font-bold text-[oklch(0.15_0.15_55)]">
                    {notices.length} NEW
                </span>
            </div>
            <div
                ref={scrollRef}
                className="scrollbar-thin h-[320px] flex-1 space-y-1.5 overflow-y-auto p-3 lg:h-[380px]"
            >
                {notices.map((notice, index) => (
                    <a
                        key={index}
                        href="#"
                        className="group flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.07] px-3 py-3 backdrop-blur-md transition-all hover:border-white/25 hover:bg-white/15"
                    >
                        <span className="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[oklch(0.725_0.175_55)] transition group-hover:scale-125" />
                        <span className="text-[13px] leading-relaxed text-white/80 group-hover:text-white">
                            {notice}
                        </span>
                    </a>
                ))}
            </div>
            <div className="mt-auto border-t border-white/10 px-5 py-3">
                <a
                    href="#"
                    className="group inline-flex items-center gap-1.5 text-xs font-bold tracking-wide text-[oklch(0.725_0.175_55)] uppercase transition hover:text-[oklch(0.85_0.10_55)]"
                >
                    View All Notices
                    <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                </a>
            </div>
        </div>
    );
}
