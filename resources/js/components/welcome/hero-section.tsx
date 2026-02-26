import { useState, useEffect } from 'react';
import { ChevronLeft, ChevronRight, Bell } from 'lucide-react';
import { NoticesEventsCard } from '@/components/welcome/notices-events-card';
import { HeroEnquireForm } from '@/components/welcome/hero-enquire-form';
import campusBg from '../../../../images/Home background/VCET-Home-1-scaled.jpg';
import highPackageImg from '../../../../images/Home background/high-package.png';
import industryReadyImg from '../../../../images/Home background/industry-ready.png';

export function HeroSection() {
    const [isLeftOpen, setIsLeftOpen] = useState(true);
    const [isRightOpen, setIsRightOpen] = useState(true);
    const [currentSlide, setCurrentSlide] = useState(0);

    const slides = [highPackageImg, industryReadyImg];

    useEffect(() => {
        const timer = setInterval(() => {
            setCurrentSlide((prev) => (prev + 1) % slides.length);
        }, 15000);
        return () => clearInterval(timer);
    }, []);

    return (
        <section className="relative flex min-h-[520px] items-center overflow-x-hidden bg-black md:min-h-[560px] lg:min-h-[640px]">
            {/* ── Background Image ── */}
            <img
                src={campusBg}
                alt="VCET Campus"
                className="absolute inset-0 h-full w-full object-cover"
            />

            {/* Overlay Extra Images */}
            {slides.map((slide, index) => (
                <img
                    key={index}
                    src={slide}
                    alt={`Overlay ${index}`}
                    className={`pointer-events-none absolute bottom-0 left-1/2 w-[90%] max-w-[320px] -translate-x-1/2 object-contain transition-opacity duration-1000 ease-in-out md:max-w-[400px] lg:max-w-[500px] ${
                        currentSlide === index ? 'opacity-100' : 'opacity-0'
                    }`}
                />
            ))}

            {/* Desktop Setup */}
            <div className="relative z-10 hidden h-full w-full items-center justify-center overflow-hidden lg:absolute lg:inset-0 lg:flex">
                {/* Left Drawer */}
                <div
                    className={`absolute top-0 bottom-0 left-0 z-20 flex items-center px-8 transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] ${isLeftOpen ? 'translate-x-0' : '-translate-x-full'}`}
                >
                    <div className="pointer-events-auto relative w-[400px] xl:w-[420px]">
                        <HeroEnquireForm onClose={() => setIsLeftOpen(false)} />
                    </div>
                </div>

                {/* Left Toggle Button (Vertical) */}
                <button
                    onClick={() => setIsLeftOpen(true)}
                    className={`absolute top-0 left-0 z-20 flex items-center justify-center rounded-br-lg bg-[oklch(0.579_0.191_252)] px-1.5 py-6 text-[13px] font-bold tracking-widest text-white shadow-xl transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] hover:brightness-110 ${!isLeftOpen ? 'translate-x-0' : '-translate-x-full'}`}
                >
                    <span
                        style={{
                            writingMode: 'vertical-rl',
                            transform: 'rotate(180deg)',
                        }}
                    >
                        ENQUIRE NOW
                    </span>
                </button>

                {/* Right Drawer */}
                <div
                    className={`absolute top-0 right-0 bottom-0 z-20 flex items-center px-8 transition-transform duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] ${isRightOpen ? 'translate-x-0' : 'translate-x-full'}`}
                >
                    <div className="pointer-events-auto relative w-[400px] xl:w-[420px]">
                        <NoticesEventsCard
                            onClose={() => setIsRightOpen(false)}
                        />
                    </div>
                </div>

                {/* Right Toggle Button (Bell Icon) */}
                <button
                    onClick={() => setIsRightOpen(true)}
                    className={`absolute top-0 right-0 z-20 flex items-center justify-center rounded-bl-lg bg-[oklch(0.725_0.175_55)] p-3.5 text-white shadow-xl transition-all duration-700 ease-[cubic-bezier(0.16,1,0.3,1)] hover:brightness-110 ${!isRightOpen ? 'translate-x-0' : 'translate-x-full'}`}
                >
                    <Bell className="h-6 w-6" />
                </button>
            </div>

            {/* Mobile / Tablet Fallback Layout Context */}
            <div className="relative z-10 flex w-full flex-col items-center justify-center gap-6 px-4 py-8 md:px-6 lg:hidden">
                <div className="w-full max-w-md">
                    <HeroEnquireForm />
                </div>
                <div className="w-full max-w-md">
                    <NoticesEventsCard />
                </div>
            </div>
        </section>
    );
}
