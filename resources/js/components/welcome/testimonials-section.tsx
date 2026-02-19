import { Quote } from 'lucide-react';
import { Card, CardContent } from '@/components/ui/card';
import { testimonials } from '@/components/welcome/data';

export function TestimonialsSection() {
    return (
        <section id="testimonials" className="bg-[oklch(37.9%_0.146_265.522)] py-12">
            <div className="mx-auto max-w-[1280px] px-4 md:px-6 lg:px-8">
                <h2 className="mb-8 flex items-center gap-3 text-4xl font-semibold text-[oklch(85.2%_0.199_91.936)]">
                    <span className="h-8 w-1 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                    Testimonials
                </h2>
                <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                    {testimonials.map((item, index) => (
                        <Card key={index} className="rounded-[26px] border-2 border-yellow-400/85 bg-white py-5 shadow-xl shadow-black/10">
                            <CardContent className="flex h-full flex-col items-center px-5 text-center">
                                <Quote className="mb-2 h-4 w-4 text-[oklch(85.2%_0.199_91.936)]" aria-hidden="true" />
                                <p className="mb-4 text-xs leading-relaxed text-slate-600">{item.text}</p>
                                <img
                                    src={item.avatar}
                                    alt={item.name}
                                    width={64}
                                    height={64}
                                    loading="lazy"
                                    className="mb-2 h-14 w-14 rounded-full border border-slate-200 object-cover"
                                />
                                <p className="text-sm font-semibold text-[oklch(37.9%_0.146_265.522)]">{item.name}</p>
                                <p className="text-xs text-slate-500">{item.role}</p>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </div>
        </section>
    );
}
