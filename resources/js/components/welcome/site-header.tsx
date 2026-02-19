import { ChevronDown, Menu } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetTrigger } from '@/components/ui/sheet';
import { navLinks } from '@/components/welcome/data';

type SiteHeaderProps = {
    scrolled: boolean;
};

export function SiteHeader({ scrolled }: SiteHeaderProps) {
    return (
        <header className={`sticky top-0 z-50 ${scrolled ? 'shadow-lg shadow-slate-200/70' : ''}`}>
            <div className="bg-[oklch(37.9%_0.146_265.522)] px-4 py-2 text-center text-xs text-white md:px-6 lg:px-8">
                <p className="font-semibold tracking-wide">VIDYAVARDHINI'S COLLEGE OF ENGINEERING & TECHNOLOGY, VASAI ROAD</p>
                <p className="mt-1 text-white/80">Approved by AICTE, DTE Maharashtra and Affiliated to University of Mumbai</p>
                <p className="mt-0.5 font-semibold text-[oklch(85.2%_0.199_91.936)]">NBA & NAAC Accredited</p>
            </div>

            <div className="border-b border-slate-200 bg-white/95 backdrop-blur-sm">
                <div className="mx-auto flex max-w-[1280px] items-center justify-end gap-3 px-4 py-3 md:px-6 lg:justify-center lg:px-8">

                    <nav className="hidden items-center justify-center gap-x-3 text-[10px] font-semibold xl:gap-x-4 xl:text-[11px] lg:flex">
                        {navLinks.map((link) => (
                            <a
                                key={link.label}
                                href={link.href}
                                className="inline-flex items-center gap-0.5 whitespace-nowrap rounded-md px-1.5 py-1 text-slate-700 transition hover:bg-[oklch(37.9%_0.146_265.522)]/5 hover:text-[oklch(37.9%_0.146_265.522)]"
                            >
                                {link.label}
                                {link.hasDropdown && <ChevronDown className="h-3 w-3" aria-hidden="true" />}
                            </a>
                        ))}
                    </nav>

                    <Sheet>
                        <SheetTrigger asChild>
                            <Button variant="outline" size="icon" className="lg:hidden" aria-label="Open menu">
                                <Menu className="h-5 w-5" />
                            </Button>
                        </SheetTrigger>
                        <SheetContent side="right" className="overflow-y-auto">
                            <SheetHeader>
                                <SheetTitle>Navigation</SheetTitle>
                            </SheetHeader>
                            <div className="space-y-1 px-4 pb-6">
                                {navLinks.map((link) => (
                                    <a
                                        key={link.label}
                                        href={link.href}
                                        className="flex items-center justify-between rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-[oklch(37.9%_0.146_265.522)]/5 hover:text-[oklch(37.9%_0.146_265.522)]"
                                    >
                                        {link.label}
                                        {link.hasDropdown && <ChevronDown className="h-4 w-4" aria-hidden="true" />}
                                    </a>
                                ))}
                            </div>
                        </SheetContent>
                    </Sheet>
                </div>
            </div>

            <div className="bg-[oklch(85.2%_0.199_91.936)]/35 px-4 py-1 text-center text-xs text-slate-700 md:px-6 lg:px-8">
                To provide technologically inspiring environment for learning.
            </div>
        </header>
    );
}
