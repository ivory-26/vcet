import { recruitersData } from '@/components/welcome/recruiters-data';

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
                <div className="marquee-track flex w-max items-center gap-8 py-6">
                    {[...recruitersData, ...recruitersData, ...recruitersData].map((recruiter, index) => (
                        <article
                            key={`${recruiter.name}-${index}`}
                            className="group flex h-32 items-center justify-center px-16 transition-transform duration-300 hover:scale-110"
                        >
                            <img 
                                src={recruiter.image} 
                                alt={`${recruiter.name} logo`}
                                className="h-full w-auto object-contain mix-blend-multiply grayscale transition-all duration-300 group-hover:grayscale-0"
                            />
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}