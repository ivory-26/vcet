import CircularGallery from '@/components/CircularGallery';
import { remarkableAchievements } from './achievements-data';

/* ── Section ── */

export function AchievementsSection() {
    return (
        <section id="achievements" className="relative overflow-hidden py-16 lg:py-24">
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                {/* Header */}
                <div className="mb-6 flex items-center gap-2">
                    <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(85.2%_0.199_91.936)] to-[oklch(75%_0.18_92)]" />
                    <div>
                        <h2 className="font-display text-4xl font-bold text-white lg:text-5xl">
                            Remarkable Achievements
                        </h2>
                        <p className="mt-1 text-sm text-white/40">Celebrating our students' exceptional accomplishments</p>
                    </div>
                </div>
            </div>

            {/* Circular Gallery — full-width canvas */}
            <div className="h-[500px] w-full lg:h-[600px]">
                <CircularGallery
                    items={remarkableAchievements}
                    bend={3}
                    textColor="#d4a843"
                    borderRadius={0.05}
                    font="bold 20px 'Outfit', sans-serif"
                />
            </div>
        </section>
    );
}
