import CircularGallery from '@/components/CircularGallery';
import { remarkableAchievements } from './achievements-data';

/* ── Section ── */

export function AchievementsSection() {
    return (
        <section id="achievements" className="relative bg-white py-12 lg:py-16">
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Header */}
                <div className="mb-6 flex items-center gap-2">
                    <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(0.725_0.175_55)] to-[oklch(0.60_0.175_55)]" />
                    <div>
                        <h2 className="font-display text-4xl font-bold text-[oklch(0.15_0.15_252)] lg:text-5xl">
                            Remarkable Achievements
                        </h2>
                        <p className="mt-1 text-sm text-[oklch(0.35_0.10_252)]">
                            Celebrating our students' exceptional
                            accomplishments
                        </p>
                    </div>
                </div>
            </div>

            {/* Circular Gallery — full-width canvas */}
            <div className="h-[650px] w-full lg:h-[750px]">
                <CircularGallery
                    items={remarkableAchievements}
                    bend={3}
                    textColor="oklch(0.284 0.074 55)"
                    borderRadius={0.05}
                    font="bold 20px 'Outfit', sans-serif"
                />
            </div>
        </section>
    );
}
