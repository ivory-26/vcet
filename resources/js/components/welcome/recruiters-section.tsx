import { recruiters } from '@/components/welcome/data';

export function RecruitersSection() {
    return (
        <section id="recruiters" className="bg-white py-12">
            <div className="mx-auto max-w-[1280px] px-4 md:px-6 lg:px-8">
                <h2 className="mb-8 flex items-center gap-3 text-4xl font-semibold text-[oklch(37.9%_0.146_265.522)]">
                    <span className="h-8 w-1 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                    Recruiters
                </h2>
                <div className="relative overflow-hidden">
                    <div className="marquee-track flex w-max items-center gap-5">
                        {[...recruiters, ...recruiters].map((recruiter, index) => (
                            <article
                                key={`${recruiter}-${index}`}
                                className="flex h-20 min-w-52 items-center justify-center rounded-xl border border-slate-200 bg-white px-8 shadow-sm"
                            >
                                <p className="text-4xl font-semibold tracking-tight text-slate-600">{recruiter}</p>
                            </article>
                        ))}
                    </div>
                </div>
            </div>
        </section>
    );
}
