import { ArrowRight, Mail } from 'lucide-react';
import { useEffect, useRef } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { notices } from '@/components/welcome/data';

export function NoticeCard() {
    const scrollRef = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const node = scrollRef.current;

        if (!node) {
            return;
        }

        const timer = setInterval(() => {
            if (node.scrollTop + node.clientHeight >= node.scrollHeight) {
                node.scrollTop = 0;
            } else {
                node.scrollTop += 1;
            }
        }, 60);

        return () => clearInterval(timer);
    }, []);

    return (
        <Card className="overflow-hidden border-slate-200 py-0 shadow-lg shadow-slate-200/70">
            <CardHeader className="bg-[oklch(37.9%_0.146_265.522)] px-4 py-3">
                <CardTitle className="flex items-center gap-2 text-base text-white">
                    <Mail className="h-4 w-4" aria-hidden="true" />
                    Notice
                </CardTitle>
            </CardHeader>
            <CardContent ref={scrollRef} className="h-[215px] space-y-1 overflow-y-auto p-3">
                {notices.map((notice, index) => (
                    <a
                        key={index}
                        href="#"
                        className="block rounded-md border border-transparent p-2 text-xs leading-relaxed text-slate-700 transition hover:border-[oklch(85.2%_0.199_91.936)]/50 hover:bg-[oklch(85.2%_0.199_91.936)]/12 hover:text-[oklch(37.9%_0.146_265.522)]"
                    >
                        {notice}
                    </a>
                ))}
            </CardContent>
            <div className="border-t border-slate-100 px-4 py-2.5">
                <a
                    href="#"
                    className="inline-flex items-center gap-1 text-xs font-semibold text-[oklch(37.9%_0.146_265.522)] hover:underline"
                >
                    More Notices
                    <ArrowRight className="h-3.5 w-3.5" />
                </a>
            </div>
        </Card>
    );
}
