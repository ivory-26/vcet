import { ChevronDown, Menu } from 'lucide-react';
import { useState } from 'react';
import { EnquireForm } from '@/components/welcome/enquire-form';
import { Button } from '@/components/ui/button';
import {
    NavigationMenu,
    NavigationMenuContent,
    NavigationMenuItem,
    NavigationMenuLink,
    NavigationMenuList,
    NavigationMenuTrigger,
    navigationMenuTriggerStyle,
} from '@/components/ui/navigation-menu';
import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetTrigger } from '@/components/ui/sheet';
import Aurora from '@/components/Aurora';
import { navLinks } from '@/components/welcome/data';
import { cn } from '@/lib/utils';

type SiteHeaderProps = {
    scrolled: boolean;
};


export function SiteHeader({ scrolled }: SiteHeaderProps) {
    const [mobileOpenDropdown, setMobileOpenDropdown] = useState<string | null>(null);
    const [isEnquireOpen, setIsEnquireOpen] = useState(false);

    const toggleMobileDropdown = (label: string) => {
        setMobileOpenDropdown((current) => (current === label ? null : label));
    };

    return (
        <header className={cn('sticky top-0 z-50 transition-shadow duration-500', scrolled && 'shadow-xl shadow-[oklch(37.9%_0.146_265.522)]/10')}>
            {/* ── Main brand bar ── */}
            <div className="relative overflow-hidden bg-[oklch(14%_0.08_270)] px-4 py-5 md:px-6 lg:px-8">
                <div className="pointer-events-none absolute inset-0 z-0">
                    <Aurora colorStops={["#1a0a50", "#080c6d", "#5227FF"]} blend={0.71} amplitude={1.0} speed={0.4} />
                </div>
                <div className="pointer-events-none absolute inset-0 z-10 bg-linear-to-b from-[oklch(12%_0.06_270)]/35 via-transparent to-[oklch(10%_0.05_270)]/45" />
                <div className="relative z-20 mx-auto flex max-w-[1340px] flex-col items-center text-center">
                    <img
                        src="/logo.webp"
                        alt="VCET Logo"
                        className="mb-3 h-16 w-16 shrink-0 object-contain drop-shadow-lg md:h-[72px] md:w-[72px]"
                    />
                    <h1 className="font-display text-base leading-tight font-bold tracking-wide text-white md:text-xl lg:text-2xl">
                        VIDYAVARDHINI'S COLLEGE OF ENGINEERING &amp; TECHNOLOGY, VASAI ROAD
                    </h1>
                    <p className="mt-1.5 text-sm leading-snug font-medium tracking-wide text-white/90 md:text-base">
                        विद्यावर्धिनीचे अभियांत्रिकी आणि तंत्रज्ञान महाविद्यालय, वसई रोड
                    </p>
                    <p className="mt-3 text-xs font-semibold tracking-wider text-white/90 md:text-sm">
                        (AN AUTONOMOUS COLLEGE, AFFILIATED TO THE UNIVERSITY OF MUMBAI, APPROVED BY AICTE, NBA &amp; NAAC ACCREDITED)
                    </p>
                </div>
            </div>

            {/* ── Navigation bar ── */}
            <div className={cn('relative border-b border-slate-200/80 transition-all duration-300', scrolled ? 'glass' : 'bg-white')}>
                <div className="mx-auto flex max-w-[1340px] items-center justify-between px-4 py-2 md:px-6 lg:justify-center lg:px-8">
                    <div className="hidden lg:block">
                        <NavigationMenu viewport={false}>
                            <NavigationMenuList className="gap-0.5">
                                {navLinks.map((link) => (
                                    <NavigationMenuItem key={link.label}>
                                        {link.dropdownItems ? (
                                            <>
                                                <NavigationMenuTrigger className="h-auto bg-transparent px-2.5 py-2 text-[10.5px] font-semibold tracking-wide text-slate-700 uppercase hover:bg-[oklch(37.9%_0.146_265.522)]/5 hover:text-[oklch(37.9%_0.146_265.522)] focus:bg-[oklch(37.9%_0.146_265.522)]/5 focus:text-[oklch(37.9%_0.146_265.522)] data-active:bg-[oklch(37.9%_0.146_265.522)]/5 data-[state=open]:bg-[oklch(37.9%_0.146_265.522)]/8 data-[state=open]:text-[oklch(37.9%_0.146_265.522)] xl:text-[11px]">
                                                    {link.label}
                                                </NavigationMenuTrigger>
                                                <NavigationMenuContent>
                                                    <ul className="grid w-[320px] gap-0.5 p-2">
                                                        {link.dropdownItems.map((item) => (
                                                            <li key={item.label}>
                                                                <NavigationMenuLink asChild>
                                                                    <a
                                                                        href={item.href}
                                                                        className="block select-none rounded-lg px-3 py-2.5 text-[13px] leading-none no-underline outline-none transition-colors hover:bg-[oklch(85.2%_0.199_91.936)]/15 hover:text-[oklch(37.9%_0.146_265.522)] focus:bg-[oklch(85.2%_0.199_91.936)]/15"
                                                                    >
                                                                        <span className="font-medium text-slate-700">
                                                                            {item.label}
                                                                        </span>
                                                                    </a>
                                                                </NavigationMenuLink>
                                                            </li>
                                                        ))}
                                                    </ul>
                                                </NavigationMenuContent>
                                            </>
                                        ) : (
                                            <NavigationMenuLink
                                                asChild
                                                className={cn(
                                                    navigationMenuTriggerStyle(),
                                                    'h-auto bg-transparent px-2.5 py-2 text-[10.5px] font-semibold tracking-wide text-slate-700 uppercase hover:bg-[oklch(37.9%_0.146_265.522)]/5 hover:text-[oklch(37.9%_0.146_265.522)] focus:bg-[oklch(37.9%_0.146_265.522)]/5 focus:text-[oklch(37.9%_0.146_265.522)] active:bg-[oklch(37.9%_0.146_265.522)]/5 xl:text-[11px]',
                                                )}
                                            >
                                                <a href={link.href}>{link.label}</a>
                                            </NavigationMenuLink>
                                        )}
                                    </NavigationMenuItem>
                                ))}
                            </NavigationMenuList>
                        </NavigationMenu>
                    </div>

                    <Sheet>
                        <SheetTrigger asChild>
                            <Button variant="outline" size="icon" className="border-slate-300 lg:hidden" aria-label="Open menu">
                                <Menu className="h-5 w-5" />
                            </Button>
                        </SheetTrigger>
                        <SheetContent side="right" className="w-80 overflow-y-auto">
                            <SheetHeader>
                                <SheetTitle className="font-display text-lg text-[oklch(37.9%_0.146_265.522)]">Navigation</SheetTitle>
                            </SheetHeader>
                            <div className="space-y-1 px-4 pb-6">
                                {navLinks.map((link) => (
                                    <div key={link.label}>
                                        {link.dropdownItems ? (
                                            <>
                                                <button
                                                    type="button"
                                                    onClick={() => toggleMobileDropdown(link.label)}
                                                    aria-expanded={mobileOpenDropdown === link.label}
                                                    className="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-700 transition hover:bg-[oklch(85.2%_0.199_91.936)]/15 hover:text-[oklch(37.9%_0.146_265.522)]"
                                                >
                                                    {link.label}
                                                    <ChevronDown
                                                        className={cn(
                                                            'h-4 w-4 text-slate-400 transition-transform duration-200',
                                                            mobileOpenDropdown === link.label && 'rotate-180 text-[oklch(37.9%_0.146_265.522)]',
                                                        )}
                                                        aria-hidden="true"
                                                    />
                                                </button>
                                                {mobileOpenDropdown === link.label && (
                                                    <div className="mt-1 space-y-0.5 border-l border-slate-200 pl-4">
                                                        {link.dropdownItems.map((item) => (
                                                            <a
                                                                key={item.label}
                                                                href={item.href}
                                                                className="block rounded-md px-3 py-2 text-sm text-slate-600 transition hover:bg-[oklch(85.2%_0.199_91.936)]/12 hover:text-[oklch(37.9%_0.146_265.522)]"
                                                            >
                                                                {item.label}
                                                            </a>
                                                        ))}
                                                    </div>
                                                )}
                                            </>
                                        ) : (
                                            <a
                                                href={link.href}
                                                className="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-[oklch(85.2%_0.199_91.936)]/15 hover:text-[oklch(37.9%_0.146_265.522)]"
                                            >
                                                {link.label}
                                            </a>
                                        )}
                                    </div>
                                ))}
                            </div>
                        </SheetContent>
                    </Sheet>
                </div>
            </div>

            {/* ── Mission ticker bar ── */}
            <div className="flex items-center justify-between gap-4 bg-linear-to-r from-[oklch(85.2%_0.199_91.936)] via-[oklch(88%_0.17_92)] to-[oklch(85.2%_0.199_91.936)] px-4 py-1.5 md:px-6 lg:px-8">
                <button
                    type="button"
                    id="pay-fees-btn"
                    className="shrink-0 rounded-md bg-[oklch(37.9%_0.146_265.522)] px-4 py-1 text-[11px] font-bold tracking-widest text-white uppercase shadow-sm transition hover:bg-[oklch(32%_0.14_265)] active:scale-95"
                >
                    Pay Fees
                </button>
                <p className="flex-1 text-center text-xs font-semibold tracking-wide text-[oklch(30%_0.14_265)]">
                    ✦&ensp;To provide technologically inspiring environment for learning&ensp;✦&ensp;Autonomous Institute&ensp;✦&ensp;Established 1994&ensp;✦
                </p>
                <button
                    type="button"
                    id="enquire-now-btn"
                    onClick={() => setIsEnquireOpen(true)}
                    className="shrink-0 rounded-md bg-[oklch(37.9%_0.146_265.522)] px-4 py-1 text-[11px] font-bold tracking-widest text-white uppercase shadow-sm transition hover:bg-[oklch(32%_0.14_265)] active:scale-95"
                >
                    Enquire Now
                </button>
            </div>

            <EnquireForm open={isEnquireOpen} onOpenChange={setIsEnquireOpen} />
        </header>
    );
}
