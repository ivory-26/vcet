import { placements } from '@/components/welcome/data';

export function PlacementsSection() {
    return (
        <section id="placements" className="bg-slate-950 py-10">
            <div className="mx-auto max-w-[1280px] px-4 md:px-6 lg:px-8">
                <h2 className="mb-7 flex items-center gap-3 text-4xl font-semibold text-white">
                    <span className="h-8 w-1 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                    Placements
                </h2>
                <div className="grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-8">
                    {placements.map((placement, index) => (
                        <div key={index} className="space-y-1 border-b border-white/20 pb-2 text-center">
                            <p className="text-4xl font-bold text-[oklch(85.2%_0.199_91.936)]">{placement.value}</p>
                            <p className="text-lg text-white/50">•</p>
                            <p className="text-sm text-white/80">{placement.year}</p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
