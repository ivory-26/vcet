import { Globe, Mail, MapPin, Phone } from 'lucide-react';
import { footerMenu, footerUseful } from '@/components/welcome/data';
import { TextHoverEffect } from '@/components/ui/text-hover-effect';
import Aurora from '@/components/Aurora';

export function FooterSection() {
    return (
        <footer className="relative min-h-[50vh] flex flex-col justify-between overflow-hidden bg-[oklch(14%_0.08_270)] text-white" id="footer">
            {/* Aurora Background Shader - Flipped colors and inverted Y-axis for footer */}
            <div className="pointer-events-none absolute inset-0 z-0 opacity-40 scale-y-[-1]">
                <Aurora colorStops={["#080c6d", "#1a0a50", "#5227FF"]} blend={0.8} amplitude={1.1} speed={0.4} />
            </div>
            <div className="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-[oklch(10%_0.05_270)] via-transparent to-transparent" />

            {/* Top border accent */}
            <div className="h-1 w-full bg-gradient-to-r from-[oklch(85.2%_0.199_91.936)] via-[oklch(90%_0.15_92)] to-[oklch(85.2%_0.199_91.936)] relative z-20" />

            <div className="mx-auto max-w-[1340px] px-4 py-14 md:px-6 lg:px-8 relative z-20">
                {/* College info row */}
                <div className="mb-10 flex flex-col items-center gap-4 text-center md:flex-row md:items-start md:text-left relative z-10">
                    <img
                        src="/logo.webp"
                        alt="VCET Logo"
                        className="h-16 w-16 shrink-0 object-contain opacity-80"
                    />
                    <div>
                        <h3 className="font-display text-lg font-bold text-white/95">
                            Vidyavardhini's College of Engineering & Technology
                        </h3>
                        <p className="mt-1 text-sm text-white/40">
                            Approved by AICTE, DTE Maharashtra &middot;and Autonomous Institute Affiliated to University of Mumbai &middot; NBA & NAAC Accredited
                        </p>
                    </div>
                </div>

                {/* 3 column grid */}
                <div className="grid gap-10 md:grid-cols-3 relative z-10">
                    <div>
                        <h4 className="mb-5 flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(85.2%_0.199_91.936)] uppercase">
                            <span className="h-4 w-0.5 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                            Menu
                        </h4>
                        <ul className="columns-2 gap-x-6 space-y-2 text-[13px]">
                            {footerMenu.map((item) => (
                                <li key={item}>
                                    <a
                                        href="#"
                                        className="text-white/50 transition hover:text-[oklch(85.2%_0.199_91.936)]"
                                    >
                                        {item}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h4 className="mb-5 flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(85.2%_0.199_91.936)] uppercase">
                            <span className="h-4 w-0.5 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                            Useful Links
                        </h4>
                        <ul className="space-y-2 text-[13px]">
                            {footerUseful.map((item) => (
                                <li key={item}>
                                    <a
                                        href="#"
                                        className="text-white/50 transition hover:text-[oklch(85.2%_0.199_91.936)]"
                                    >
                                        {item}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    <div>
                        <h4 className="mb-5 flex items-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(85.2%_0.199_91.936)] uppercase">
                            <span className="h-4 w-0.5 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                            Contact Us
                        </h4>
                        <div className="space-y-4 text-[13px]">
                            <div className="flex items-start gap-3">
                                <div className="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/[0.06]">
                                    <MapPin className="h-3.5 w-3.5 text-[oklch(85.2%_0.199_91.936)]" />
                                </div>
                                <p className="text-white/55">K.T. Marg, Vartak College Campus, Vasai Road (W), Dist-Palghar, Vasai, Maharashtra 401202</p>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/[0.06]">
                                    <Phone className="h-3.5 w-3.5 text-[oklch(85.2%_0.199_91.936)]" />
                                </div>
                                <div className="space-y-1 text-white/55">
                                    <p>+91 7972019454 / +91 7523815747</p>
                                    <p>0250 233 8234 (6 lines)</p>
                                </div>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/[0.06]">
                                    <Mail className="h-3.5 w-3.5 text-[oklch(85.2%_0.199_91.936)]" />
                                </div>
                                <p className="text-white/55">vcet_inbox@vcet.edu.in</p>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white/[0.06]">
                                    <Globe className="h-3.5 w-3.5 text-[oklch(85.2%_0.199_91.936)]" />
                                </div>
                                <a href="https://vcet.edu.in" className="text-white/55 transition hover:text-[oklch(85.2%_0.199_91.936)]">
                                    www.vcet.edu.in
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Text Hover Effect for VCET */}
                <div className="mt-8 w-full border-t border-white/[0.06] relative z-20">
                    <div className="w-full relative z-10">
                        <TextHoverEffect text="VCET" />
                    </div>
                </div>

                {/* Copyright */}
                <div className="border-t border-white/[0.06] flex flex-col items-center justify-between gap-3 pt-6 pb-6 text-xs text-white/30 sm:flex-row relative z-20">
                    <p>© Copyright 2025 VCET &middot; All Rights Reserved.</p>
                    <p>Designed & Developed by VCET</p>
                </div>

                {/* Google Map Section */}
                <div className="mt-8 border-t border-white/[0.06] pt-8 relative z-20">
                    <h4 className="mb-5 flex items-center justify-center gap-2 text-xs font-bold tracking-[0.2em] text-[oklch(85.2%_0.199_91.936)] uppercase">
                        <span className="h-4 w-0.5 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                        Find Us on Map
                        <span className="h-4 w-0.5 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                    </h4>
                    <div className="overflow-hidden rounded-2xl border border-white/10 shadow-2xl">
                        <iframe
                            src="https://maps.google.com/maps?q=Vidyavardhini's%20College%20of%20Engineering%20and%20Technology,%20K.T.%20Marg,%20Vartak%20College%20Campus,%20Vasai%20Road%20West,%20Palghar,%20Maharashtra%20401202&t=&z=17&ie=UTF8&iwloc=&output=embed"
                            width="100%"
                            height="400"
                            style={{ border: 0 }}
                            allowFullScreen
                            loading="lazy"
                            referrerPolicy="no-referrer-when-downgrade"
                            className="w-full"
                            title="VCET College Location - K.T. Marg, Vartak College Campus, Vasai Road"
                        />
                    </div>
                </div>
            </div>

            {/* Decorative glow in corner */}
            <div className="pointer-events-none absolute -right-40 -bottom-40 h-[400px] w-[400px] rounded-full bg-[oklch(37.9%_0.146_265.522)]/20 blur-[120px]" />
        </footer>
    );
}
