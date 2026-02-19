import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { events } from '@/components/welcome/data';

export function EventsCard() {
    return (
        <Card className="overflow-hidden border-slate-200 py-0 shadow-lg shadow-slate-200/70">
            <CardHeader className="bg-[oklch(37.9%_0.146_265.522)] px-4 py-3">
                <CardTitle className="text-base text-white">Upcoming Events</CardTitle>
            </CardHeader>
            <CardContent className="space-y-2 p-3">
                {events.map((event, index) => (
                    <a
                        key={index}
                        href="#"
                        className="flex items-start gap-3 rounded-md border border-transparent p-2 transition hover:border-[oklch(85.2%_0.199_91.936)]/50 hover:bg-[oklch(85.2%_0.199_91.936)]/12"
                    >
                        <div className="min-w-[54px] rounded-md border border-slate-200 bg-slate-50 p-1.5 text-center">
                            <p className="text-[10px] font-semibold text-[oklch(37.9%_0.146_265.522)]">{event.day}</p>
                            <p className="text-[10px] text-slate-500">{event.month}</p>
                            <p className="mt-1 rounded-sm bg-[oklch(85.2%_0.199_91.936)] px-1 py-0.5 text-[10px] font-bold text-[oklch(37.9%_0.146_265.522)]">
                                {event.year}
                            </p>
                        </div>
                        <p className="text-xs leading-relaxed text-slate-700">{event.title}</p>
                    </a>
                ))}
            </CardContent>
        </Card>
    );
}
