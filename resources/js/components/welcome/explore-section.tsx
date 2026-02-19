import { CalendarDays, ExternalLink, GraduationCap, Play } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { exploreTags } from '@/components/welcome/data';

export function ExploreSection() {
    const [tab, setTab] = useState<'video' | 'erp' | 'convocation'>('video');
    const tabs = [
        { value: 'video', label: 'Video', icon: Play },
        { value: 'erp', label: 'ERP Portal', icon: CalendarDays },
        { value: 'convocation', label: 'Convocation', icon: GraduationCap },
    ] as const;

    return (
        <section id="explore" className="bg-[oklch(37.9%_0.146_265.522)] py-12">
            <div className="mx-auto max-w-[1280px] px-4 md:px-6 lg:px-8">
                <div className="mb-7 grid gap-4 md:grid-cols-[1fr_auto] md:items-center">
                    <h2 className="flex items-center gap-3 text-4xl font-semibold text-white">
                        <span className="h-8 w-1 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                        Explore Us
                    </h2>
                    <div className="grid grid-cols-3 gap-2 rounded-xl bg-white/10 p-1">
                        {tabs.map((item) => (
                            <Button
                                key={item.value}
                                type="button"
                                variant="ghost"
                                onClick={() => setTab(item.value)}
                                className={`h-11 rounded-lg text-sm font-semibold ${
                                    tab === item.value
                                        ? 'bg-[oklch(85.2%_0.199_91.936)] text-[oklch(37.9%_0.146_265.522)] hover:bg-[oklch(85.2%_0.199_91.936)]'
                                        : 'text-white hover:bg-white/10 hover:text-white'
                                }`}
                            >
                                <item.icon className="h-4 w-4" />
                                {item.label}
                            </Button>
                        ))}
                    </div>
                </div>

                {tab === 'video' && (
                    <div className="grid gap-4 lg:grid-cols-[1.1fr_1fr]">
                        <article className="overflow-hidden rounded-2xl border border-white/20">
                            <div className="relative">
                                <img
                                    src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=900&h=500&fit=crop"
                                    alt="VCET video section"
                                    width={900}
                                    height={500}
                                    className="h-[340px] w-full object-cover"
                                />
                                <div className="absolute inset-0 bg-black/30" />
                                <button
                                    type="button"
                                    aria-label="Play video"
                                    className="absolute top-1/2 left-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-[oklch(85.2%_0.199_91.936)] text-[oklch(37.9%_0.146_265.522)]"
                                >
                                    <Play className="ml-0.5 h-6 w-6 fill-current" />
                                </button>
                            </div>
                        </article>
                        <div className="grid gap-3 sm:grid-cols-2">
                            {exploreTags.map((tag) => (
                                <button
                                    key={tag}
                                    type="button"
                                    className="rounded-xl border border-white/30 bg-[oklch(85.2%_0.199_91.936)]/85 px-4 py-3 text-sm font-semibold text-[oklch(37.9%_0.146_265.522)] transition hover:bg-[oklch(85.2%_0.199_91.936)]"
                                >
                                    {tag}
                                </button>
                            ))}
                        </div>
                    </div>
                )}

                {tab === 'erp' && (
                    <div className="grid gap-3 md:grid-cols-2 lg:grid-cols-3">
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
                                className="flex items-center justify-between rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm font-medium text-white transition hover:bg-white/15"
                            >
                                {item}
                                <ExternalLink className="h-4 w-4 opacity-80" />
                            </a>
                        ))}
                    </div>
                )}

                {tab === 'convocation' && (
                    <div className="grid gap-4 md:grid-cols-2">
                        <Card className="border-white/20 bg-white/10 py-5 text-white shadow-none">
                            <CardHeader className="pb-2">
                                <CardTitle className="text-lg">Convocation Highlights</CardTitle>
                            </CardHeader>
                            <CardContent className="space-y-2 text-sm text-white/85">
                                <p>• Degree distribution for UG and PG students.</p>
                                <p>• Industry keynote and alumni excellence awards.</p>
                                <p>• Academic topper recognition and medal ceremony.</p>
                                <p>• Parent and student facilitation desk support.</p>
                            </CardContent>
                        </Card>
                        <div className="overflow-hidden rounded-2xl border border-white/20">
                            <img
                                src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?w=900&h=560&fit=crop"
                                alt="Convocation"
                                width={900}
                                height={560}
                                className="h-full w-full object-cover"
                                loading="lazy"
                            />
                        </div>
                    </div>
                )}
            </div>
        </section>
    );
}
