import { Head } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import { AchievementsSection } from '@/components/welcome/achievements-section';
import { ExploreSection } from '@/components/welcome/explore-section';
import { FooterSection } from '@/components/welcome/footer-section';
import { GallerySection } from '@/components/welcome/gallery-section';
import { HeroSection } from '@/components/welcome/hero-section';
import { PlacementsSection } from '@/components/welcome/placements-section';
import { RecruitersSection } from '@/components/welcome/recruiters-section';
import { ProgressiveBlur } from '@/components/welcome/progressive-blur';
import { SiteHeader } from '@/components/welcome/site-header';
import { TestimonialsSection } from '@/components/welcome/testimonials-section';
import { WelcomePageStyles } from '@/components/welcome/welcome-page-styles';
import { AboutSection } from '@/components/welcome/about-section';
import { WelcomePopup } from '@/components/welcome/welcome-popup';

export default function Welcome() {
    const [scrolled, setScrolled] = useState(false);

    useEffect(() => {
        const onScroll = () => setScrolled(window.scrollY > 28);
        window.addEventListener('scroll', onScroll);

        return () => window.removeEventListener('scroll', onScroll);
    }, []);

    return (
        <>
            <Head title="VCET - Vidyavardhini's College of Engineering & Technology, Vasai">
                <meta
                    name="description"
                    content="VCET Vasai homepage prototype with notices, events, placements, recruiters, achievements, explore, gallery, testimonials and full footer content."
                />
            </Head>

            <a
                href="#main-content"
                className="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-100 focus:rounded-md focus:bg-white focus:px-3 focus:py-2 focus:text-sm"
            >
                Skip to content
            </a>

            <div className="min-h-screen overflow-x-hidden bg-white">
                <SiteHeader scrolled={scrolled} />
                <WelcomePopup />

                <main id="main-content">
                    <HeroSection />
                    <AboutSection />
                    <PlacementsSection />
                    
                    {/* Seamless blur boundary: dark placements ↔ light recruiters */}
                    <div className="pointer-events-none relative z-10 -mb-10 -mt-10 h-20 w-full">
                        <ProgressiveBlur direction="center" />
                    </div>
                    
                    <RecruitersSection />
                    
                    {/* Seamless blur boundary: light recruiters ↔ dark achievements */}
                    <div className="pointer-events-none relative z-10 -mb-10 -mt-10 h-20 w-full">
                        <ProgressiveBlur direction="center" />
                    </div>
                    
                    <div className="relative bg-white">
                        <AchievementsSection />
                        
                        {/* Seamless blur boundary: achievements ↔ explore */}
                        <div className="pointer-events-none relative z-10 -mb-10 -mt-10 h-20 w-full">
                            <ProgressiveBlur direction="center" />
                        </div>
                        
                        <ExploreSection />
                        
                        {/* Seamless blur boundary: explore ↔ gallery */}
                        <div className="pointer-events-none relative z-10 -mb-10 -mt-10 h-20 w-full">
                            <ProgressiveBlur direction="center" />
                        </div>
                        
                        <GallerySection />
                        <TestimonialsSection />
                    </div>
                </main>

                <FooterSection />
            </div>

            <WelcomePageStyles />
        </>
    );
}
