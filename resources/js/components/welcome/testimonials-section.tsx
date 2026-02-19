import { Quote } from 'lucide-react';
import { testimonials } from '@/components/welcome/data';

export function TestimonialsSection() {
    return (
        <section id="testimonials" className="noise-overlay relative overflow-hidden bg-gradient-to-br from-[oklch(37.9%_0.146_265.522)] via-[oklch(33%_0.14_268)] to-[oklch(28%_0.12_262)] py-16 lg:py-20">
            <div className="relative z-10 mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                <div className="mb-12 text-center">
                    <h2 className="font-display text-4xl font-bold text-white lg:text-5xl">
                        What Our <span className="text-[oklch(85.2%_0.199_91.936)]">Alumni</span> Say
                    </h2>
                    <p className="mt-3 text-sm text-white/45">Voices from the VCET community across the globe</p>
                </div>

                <div className="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
                    {testimonials.map((item, index) => (
                        <article
                            key={index}
                            className="card-lift group relative overflow-hidden rounded-3xl border border-white/10 bg-white/[0.06] p-6 backdrop-blur-sm transition-all hover:border-[oklch(85.2%_0.199_91.936)]/25 hover:bg-white/[0.1]"
                        >
                            {/* Gold quote mark */}
                            <div className="mb-4 flex h-9 w-9 items-center justify-center rounded-xl bg-[oklch(85.2%_0.199_91.936)]/15">
                                <Quote className="h-4 w-4 text-[oklch(85.2%_0.199_91.936)]" aria-hidden="true" />
                            </div>

                            <p className="mb-6 text-[13px] leading-relaxed text-white/70">{item.text}</p>

                            {/* Author */}
                            <div className="mt-auto flex items-center gap-3 border-t border-white/10 pt-4">
                                <img
                                    src={item.avatar}
                                    alt={item.name}
                                    width={48}
                                    height={48}
                                    loading="lazy"
                                    className="h-11 w-11 rounded-full border-2 border-[oklch(85.2%_0.199_91.936)]/30 object-cover"
                                />
                                <div>
                                    <p className="text-sm font-bold text-white">{item.name}</p>
                                    <p className="text-[11px] text-[oklch(85.2%_0.199_91.936)]/80">{item.role}</p>
                                </div>
                            </div>

                            {/* Decorative corner accent */}
                            <div className="pointer-events-none absolute -top-6 -right-6 h-20 w-20 rounded-full bg-[oklch(85.2%_0.199_91.936)]/[0.04] transition group-hover:bg-[oklch(85.2%_0.199_91.936)]/[0.08]" />
                        </article>
                    ))}
                </div>
            </div>

            {/* Background glow */}
            <div className="pointer-events-none absolute top-1/2 left-1/2 h-[500px] w-[500px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[oklch(85.2%_0.199_91.936)]/[0.03] blur-[100px]" />
        </section>
    );
}
