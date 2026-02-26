import { Globe, Mail, MapPin, Phone } from 'lucide-react';
import { footerMenu, footerUseful } from '@/components/welcome/data';
import { TextHoverEffect } from '@/components/ui/text-hover-effect';
import Aurora from '@/components/Aurora';
import { SocialLinks } from '@/components/welcome/social-links';

export function FooterSection() {
    return (
        <footer
            className="relative flex min-h-[50vh] flex-col justify-between overflow-hidden bg-white text-[oklch(0.15_0.15_252)]"
            id="footer"
        >
            {/* Aurora Background Shader */}
            <div className="pointer-events-none absolute inset-0 z-0 scale-y-[-1] opacity-50">
                <Aurora
                    colorStops={[
                        'oklch(0.98 0.02 340)',
                        'oklch(0.97 0.04 275)',
                        'oklch(0.99 0.01 252)',
                    ]}
                    blend={0.6}
                    amplitude={0.8}
                    speed={0.4}
                />
            </div>
            <div className="pointer-events-none absolute inset-0 z-10 bg-linear-to-t from-white/80 via-transparent to-transparent" />

            {/* Top border accent */}
            <div className="relative z-20 h-1 w-full bg-gradient-to-r from-[oklch(0.725_0.175_55)] via-[oklch(0.85_0.10_55)] to-[oklch(0.725_0.175_55)]" />

            <div className="relative z-20 mx-auto max-w-[1340px] px-4 py-14 md:px-6 lg:px-8">
                {/* College info row */}
                <div className="relative z-10 mb-10 flex flex-col items-center gap-4 text-center md:flex-row md:items-start md:text-left">
                    <img
                        src="/logo.webp"
                        alt="VCET Logo"
                        className="h-16 w-16 shrink-0 object-contain opacity-80"
                    />
                    <div>
                        <h3 className="font-display text-lg font-bold text-[oklch(0.15_0.15_252)]">
                            Vidyavardhini's College of Engineering & Technology
                        </h3>
                        <p className="mt-1 text-sm text-[oklch(0.45_0.08_252)]">
                            Approved by AICTE, DTE Maharashtra &middot;and
                            Autonomous Institute Affiliated to University of
                            Mumbai &middot; NBA & NAAC Accredited
                        </p>
                        <div className="mt-6 flex justify-center md:justify-start">
                            <SocialLinks />
                        </div>
                    </div>
                </div>

                {/* 3 column grid */}
                <div className="relative z-10 grid gap-10 md:grid-cols-3">
                    <div>
                        <h4 className="mb-5 flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(0.725_0.175_55)] uppercase">
                            <span className="h-4 w-0.5 rounded-full bg-[oklch(0.725_0.175_55)]" />
                            Menu
                        </h4>
                        <ul className="columns-2 space-y-2 gap-x-6 text-[13px]">
                            {footerMenu.map((item) => (
                                <li key={item}>
                                    <a
                                        href="#"
                                        className="text-[oklch(0.45_0.08_252)] transition hover:text-[oklch(0.725_0.175_55)]"
                                    >
                                        {item}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h4 className="mb-5 flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(0.725_0.175_55)] uppercase">
                            <span className="h-4 w-0.5 rounded-full bg-[oklch(0.725_0.175_55)]" />
                            Useful Links
                        </h4>
                        <ul className="space-y-2 text-[13px]">
                            {footerUseful.map((item) => (
                                <li key={item}>
                                    <a
                                        href="#"
                                        className="text-[oklch(0.45_0.08_252)] transition hover:text-[oklch(0.725_0.175_55)]"
                                    >
                                        {item}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h4 className="mb-5 flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(0.725_0.175_55)] uppercase">
                            <span className="h-4 w-0.5 rounded-full bg-[oklch(0.725_0.175_55)]" />
                            Contact Us
                        </h4>
                        <div className="space-y-4 text-[13px]">
                            <div className="flex items-start gap-3">
                                <div className="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[oklch(0.15_0.15_252)]/6">
                                    <MapPin className="h-3.5 w-3.5 text-[oklch(0.725_0.175_55)]" />
                                </div>
                                <p className="text-[oklch(0.45_0.08_252)]">
                                    K.T. Marg, Vartak College Campus, Vasai Road
                                    (W), Dist-Palghar, Vasai, Maharashtra 401202
                                </p>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[oklch(0.15_0.15_252)]/6">
                                    <Phone className="h-3.5 w-3.5 text-[oklch(0.725_0.175_55)]" />
                                </div>
                                <div className="space-y-1 text-[oklch(0.45_0.08_252)]">
                                    <p>+91 7972019454 / +91 7523815747</p>
                                    <p>0250 233 8234 (6 lines)</p>
                                </div>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[oklch(0.15_0.15_252)]/6">
                                    <Mail className="h-3.5 w-3.5 text-[oklch(0.725_0.175_55)]" />
                                </div>
                                <p className="text-[oklch(0.45_0.08_252)]">
                                    vcet_inbox@vcet.edu.in
                                </p>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-[oklch(0.15_0.15_252)]/6">
                                    <Globe className="h-3.5 w-3.5 text-[oklch(0.725_0.175_55)]" />
                                </div>
                                <a
                                    href="https://vcet.edu.in"
                                    className="text-[oklch(0.45_0.08_252)] transition hover:text-[oklch(0.725_0.175_55)]"
                                >
                                    www.vcet.edu.in
                                </a>
                            </div>

                            {/* Embedded Map */}
                            <div className="relative z-20 mt-8 overflow-hidden rounded-xl border border-[oklch(0.15_0.15_252)]/10 shadow-lg">
                                <iframe
                                    src="https://maps.google.com/maps?q=Vidyavardhini's%20College%20of%20Engineering%20and%20Technology,%20K.T.%20Marg,%20Vartak%20College%20Campus,%20Vasai%20Road%20West,%20Palghar,%20Maharashtra%20401202&t=&z=16&ie=UTF8&iwloc=&output=embed"
                                    width="100%"
                                    height="200"
                                    style={{ border: 0 }}
                                    allowFullScreen
                                    loading="lazy"
                                    referrerPolicy="no-referrer-when-downgrade"
                                    className="w-full"
                                    title="VCET College Location"
                                />
                            </div>
                        </div>
                    </div>
                </div>

                {/* Text Hover Effect for VCET */}
                <div className="relative z-20 mt-8 w-full border-t border-[oklch(0.15_0.15_252)]/10">
                    <div className="relative z-10 w-full">
                        <TextHoverEffect text="VCET" />
                    </div>
                </div>

                {/* Copyright */}
                <div className="relative z-20 flex flex-col items-center justify-between gap-3 border-t border-[oklch(0.15_0.15_252)]/10 pt-6 pb-6 text-xs text-[oklch(0.55_0.05_252)] sm:flex-row">
                    <p>© Copyright 2026 VCET &middot; All Rights Reserved.</p>
                    <p>Designed & Developed by VCET</p>
                </div>
            </div>

            {/* Decorative glow in corner */}
            <div className="pointer-events-none absolute -right-40 -bottom-40 h-[400px] w-[400px] rounded-full bg-[oklch(0.725_0.175_55)]/10 blur-[120px]" />
        </footer>
    );
}
