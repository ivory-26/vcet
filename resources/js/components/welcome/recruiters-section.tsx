import { Briefcase } from 'lucide-react';
import { recruiters } from '@/components/welcome/data';

export function RecruitersSection() {
    return (
        <section id="recruiters" className="relative overflow-hidden bg-gradient-to-b from-[oklch(98.8%_0.002_265)] to-[oklch(97.5%_0.003_265)] py-16 lg:py-20">
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                <div className="mb-10 flex items-center gap-2">
                    <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(85.2%_0.199_91.936)] to-[oklch(75%_0.18_92)]" />
                    <h2 className="font-display text-4xl font-bold text-[oklch(37.9%_0.146_265.522)] lg:text-5xl">Our Recruiters</h2>
                </div>
            </div>

            {/* Marquee */}
            <div className="relative">

                <div className="marquee-track flex w-max items-center gap-6 py-4">
                    {[...recruiters, ...recruiters, ...recruiters].map((recruiter, index) => (
                        <article
                            key={`${recruiter}-${index}`}
                            className="card-lift flex h-24 min-w-56 items-center justify-center rounded-2xl border border-[oklch(45%_0.12_265)]/50 bg-[oklch(37.9%_0.146_265.522)] px-8 shadow-lg shadow-[oklch(37.9%_0.146_265.522)]/25"
                        >
                            <div className="flex items-center gap-3">
                                <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[oklch(45%_0.12_265)]">
                                    <Briefcase className="h-5 w-5 text-[oklch(85.2%_0.199_91.936)]" />
                                </div>
                                <p className="text-lg font-bold tracking-tight text-[oklch(85.2%_0.199_91.936)]">{recruiter}</p>
                            </div>
                        </article>
                    ))}
                </div>
            </div>

        </section>
    );
}