import { EventsCard } from '@/components/welcome/events-card';
import { NoticeCard } from '@/components/welcome/notice-card';

export function HeroSection() {
    return (
        <section className="relative min-h-[520px] overflow-hidden bg-black md:min-h-[560px] lg:min-h-[600px]">
            {/* ── Looping background video ── */}
            <video
                autoPlay
                loop
                muted
                playsInline
                className="absolute inset-0 h-full w-full object-cover"
                poster="https://images.unsplash.com/photo-1562774053-701939374585?w=1400&h=800&fit=crop"
            >
                <source src="/video/campus.mp4" type="video/mp4" />
            </video>

            {/* Dark overlay for readability */}
            <div className="absolute inset-0 bg-gradient-to-b from-black/50 via-black/40 to-black/60" />

            {/* ── Content overlay ── */}
            <div className="relative z-10 mx-auto flex h-full min-h-[inherit] max-w-[1340px] flex-col items-center justify-center gap-6 px-4 py-8 md:px-6 lg:flex-row lg:items-stretch lg:justify-between lg:px-8 lg:py-10">
                {/* Left – Notices */}
                <div className="w-full max-w-md lg:max-w-[380px]">
                    <NoticeCard />
                </div>

                {/* Center tagline (visible on lg+) */}
                <div className="hidden flex-1 flex-col items-center justify-center lg:flex">
                    <h2 className="animate-fadeInUp font-display text-center text-3xl leading-tight font-bold text-white xl:text-4xl">
                        Shaping Tomorrow's Engineers
                    </h2>
                    <p className="animate-fadeInUp mt-3 max-w-sm text-center text-sm text-white/70" style={{ animationDelay: '0.15s' }}>
                        Where innovation meets academic excellence since 1994
                    </p>
                </div>

                {/* Right – Events */}
                <div className="w-full max-w-md lg:max-w-[380px]">
                    <EventsCard />
                </div>
            </div>
        </section>
    );
}
