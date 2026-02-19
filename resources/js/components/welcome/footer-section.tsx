import { Globe, MapPin, Phone } from 'lucide-react';
import { Separator } from '@/components/ui/separator';
import { footerMenu, footerUseful } from '@/components/welcome/data';

export function FooterSection() {
    return (
        <footer className="bg-slate-700 text-slate-100" id="footer">
            <div className="mx-auto max-w-[1280px] px-4 py-10 md:px-6 lg:px-8">
                <div className="grid gap-8 md:grid-cols-3">
                    <div>
                        <h3 className="mb-4 text-xs font-semibold tracking-[0.2em] text-white/95 uppercase">Menu</h3>
                        <ul className="space-y-1.5 text-xs text-white/75">
                            {footerMenu.map((item) => (
                                <li key={item}>
                                    <a href="#" className="transition hover:text-white">
                                        {item}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>
                    <div>
                        <h3 className="mb-4 text-xs font-semibold tracking-[0.2em] text-white/95 uppercase">Useful Links</h3>
                        <ul className="space-y-1.5 text-xs text-white/75">
                            {footerUseful.map((item) => (
                                <li key={item}>
                                    <a href="#" className="transition hover:text-white">
                                        {item}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>
                    <div>
                        <h3 className="mb-4 text-xs font-semibold tracking-[0.2em] text-white/95 uppercase">Contact</h3>
                        <div className="space-y-3 text-xs text-white/75">
                            <div className="flex items-start gap-2">
                                <MapPin className="mt-0.5 h-4 w-4 text-white/90" />
                                <p>K.T. Marg, Varai Road (W), Dist. Palghar, Vasai, Maharashtra 401202</p>
                            </div>
                            <div className="flex items-center gap-2">
                                <Phone className="h-4 w-4 text-white/90" />
                                <p>+91 7972019454 +91 7523815747</p>
                            </div>
                            <div className="flex items-center gap-2">
                                <Phone className="h-4 w-4 text-white/90" />
                                <p>0250 233 8234 (6 lines)</p>
                            </div>
                            <div className="flex items-center gap-2">
                                <Globe className="h-4 w-4 text-white/90" />
                                <p>vcet_inbox@vcet.edu.in</p>
                            </div>
                        </div>
                    </div>
                </div>

                <Separator className="my-6 bg-white/20" />

                <div className="flex flex-col items-center justify-between gap-2 text-xs text-white/75 sm:flex-row">
                    <p>© Copyright 2025 VCET All Rights Reserved.</p>
                    <p>Designed by VCET</p>
                </div>
            </div>
        </footer>
    );
}
