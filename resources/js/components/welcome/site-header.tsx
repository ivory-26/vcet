import { ChevronDown, Menu, Search } from 'lucide-react';
import { useState } from 'react';
import nbaLogo from '../../../../images/cert-logos/National_Board_of_Accreditation.png';
import naacLogo from '../../../../images/cert-logos/naac logo.png';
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
import {
    Sheet,
    SheetContent,
    SheetHeader,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { navLinks } from '@/components/welcome/data';
import { cn } from '@/lib/utils';

type SiteHeaderProps = {
    scrolled: boolean;
};

export function SiteHeader({ scrolled }: SiteHeaderProps) {
    const [mobileOpenDropdown, setMobileOpenDropdown] = useState<string | null>(
        null,
    );

    const toggleMobileDropdown = (label: string) => {
        setMobileOpenDropdown((current) => (current === label ? null : label));
    };

    return (
        <header
            className={cn(
                'sticky top-0 z-50 transition-shadow duration-500',
                scrolled && 'shadow-xl shadow-[oklch(0.579_0.191_252)]/10',
            )}
        >
            {/* ── Main brand bar ── */}
            <div className="relative overflow-hidden bg-white px-4 py-5 md:px-6 lg:px-8">
                <div className="pointer-events-none absolute inset-x-0 -top-1/2 bottom-0 h-[200%] w-full bg-[radial-gradient(ellipse_at_top,_oklch(0.849_0.107_252/_0.35)_0%,_transparent_60%)]" />
                <div className="relative z-20 mx-auto flex max-w-[1340px] flex-col items-center text-center">
                    {/* Row 1 — Icon + English name */}
                    <div className="flex items-center justify-center gap-3 md:gap-4">
                        <img
                            src="/logo.webp"
                            alt="VCET Logo"
                            className="h-14 w-14 shrink-0 object-contain drop-shadow-lg md:h-[68px] md:w-[68px]"
                        />
                        <h1 className="font-display text-base leading-tight font-bold tracking-wide text-[oklch(0.15_0.15_252)] md:text-xl lg:text-2xl">
                            VIDYAVARDHINI'S COLLEGE OF ENGINEERING &amp;
                            TECHNOLOGY, VASAI ROAD
                        </h1>
                    </div>

                    {/* Row 2 — Marathi name */}
                    <p className="mt-1.5 text-sm leading-snug font-medium tracking-wide text-[oklch(0.35_0.10_252)] md:text-base">
                        विद्यावर्धिनीचे अभियांत्रिकी आणि तंत्रज्ञान महाविद्यालय,
                        वसई रोड
                    </p>

                    {/* Row 3 — Cert logos */}
                    <div className="mt-3 flex items-center justify-center gap-4 md:gap-6">
                        <img
                            src={nbaLogo}
                            alt="NBA Accredited"
                            className="h-10 w-auto object-contain drop-shadow-sm md:h-12"
                        />
                        <img
                            src={naacLogo}
                            alt="NAAC Accredited"
                            className="h-10 w-auto object-contain drop-shadow-sm md:h-12"
                        />
                    </div>

                    {/* Row 4 — Subheading */}
                    <p className="mt-2 text-xs font-semibold tracking-wider text-[oklch(0.45_0.08_252)] md:text-sm">
                        (AN AUTONOMOUS COLLEGE, AFFILIATED TO THE UNIVERSITY OF
                        MUMBAI, APPROVED BY AICTE, NBA &amp; NAAC ACCREDITED)
                    </p>
                </div>
            </div>

            {/* ── Navigation bar ── */}
            <div
                className={cn(
                    'relative border-b border-slate-200/80 transition-all duration-300',
                    scrolled ? 'glass' : 'bg-white',
                )}
            >
                <div className="mx-auto flex max-w-[1340px] items-center justify-between px-4 py-2 md:px-6 lg:justify-center lg:px-8">
                    <div className="hidden lg:block">
                        <NavigationMenu viewport={false}>
                            <NavigationMenuList className="gap-0.5">
                                {navLinks.map((link) => (
                                    <NavigationMenuItem key={link.label}>
                                        {link.dropdownItems ? (
                                            <>
                                                <NavigationMenuTrigger className="h-auto bg-transparent px-2.5 py-2 text-[10.5px] font-semibold tracking-wide text-slate-700 uppercase hover:bg-[oklch(0.579_0.191_252)]/5 hover:text-[oklch(0.579_0.191_252)] focus:bg-[oklch(0.579_0.191_252)]/5 focus:text-[oklch(0.579_0.191_252)] data-active:bg-[oklch(0.579_0.191_252)]/5 data-[state=open]:bg-[oklch(0.579_0.191_252)]/8 data-[state=open]:text-[oklch(0.579_0.191_252)] xl:text-[11px]">
                                                    {link.label}
                                                </NavigationMenuTrigger>
                                                <NavigationMenuContent>
                                                    <ul className="grid w-[320px] gap-0.5 p-2">
                                                        {link.dropdownItems.map(
                                                            (item) => (
                                                                <li
                                                                    key={
                                                                        item.label
                                                                    }
                                                                >
                                                                    <NavigationMenuLink
                                                                        asChild
                                                                    >
                                                                        <a
                                                                            href={
                                                                                item.href
                                                                            }
                                                                            className="block rounded-lg px-3 py-2.5 text-[13px] leading-none no-underline transition-colors outline-none select-none hover:bg-[oklch(0.725_0.175_55)]/15 hover:text-[oklch(0.579_0.191_252)] focus:bg-[oklch(0.725_0.175_55)]/15"
                                                                        >
                                                                            <span className="font-medium text-slate-700">
                                                                                {
                                                                                    item.label
                                                                                }
                                                                            </span>
                                                                        </a>
                                                                    </NavigationMenuLink>
                                                                </li>
                                                            ),
                                                        )}
                                                    </ul>
                                                </NavigationMenuContent>
                                            </>
                                        ) : (
                                            <NavigationMenuLink
                                                asChild
                                                className={cn(
                                                    navigationMenuTriggerStyle(),
                                                    'h-auto bg-transparent px-2.5 py-2 text-[10.5px] font-semibold tracking-wide text-slate-700 uppercase hover:bg-[oklch(0.579_0.191_252)]/5 hover:text-[oklch(0.579_0.191_252)] focus:bg-[oklch(0.579_0.191_252)]/5 focus:text-[oklch(0.579_0.191_252)] active:bg-[oklch(0.579_0.191_252)]/5 xl:text-[11px]',
                                                )}
                                            >
                                                <a href={link.href}>
                                                    {link.label}
                                                </a>
                                            </NavigationMenuLink>
                                        )}
                                    </NavigationMenuItem>
                                ))}
                            </NavigationMenuList>
                        </NavigationMenu>
                    </div>

                    <Sheet>
                        <SheetTrigger asChild>
                            <Button
                                variant="outline"
                                size="icon"
                                className="border-slate-300 lg:hidden"
                                aria-label="Open menu"
                            >
                                <Menu className="h-5 w-5" />
                            </Button>
                        </SheetTrigger>
                        <SheetContent
                            side="right"
                            className="w-80 overflow-y-auto"
                        >
                            <SheetHeader>
                                <SheetTitle className="font-display text-lg text-[oklch(0.579_0.191_252)]">
                                    Navigation
                                </SheetTitle>
                            </SheetHeader>
                            <div className="space-y-1 px-4 pb-6">
                                {navLinks.map((link) => (
                                    <div key={link.label}>
                                        {link.dropdownItems ? (
                                            <>
                                                <button
                                                    type="button"
                                                    onClick={() =>
                                                        toggleMobileDropdown(
                                                            link.label,
                                                        )
                                                    }
                                                    aria-expanded={
                                                        mobileOpenDropdown ===
                                                        link.label
                                                    }
                                                    className="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-700 transition hover:bg-[oklch(0.725_0.175_55)]/15 hover:text-[oklch(0.579_0.191_252)]"
                                                >
                                                    {link.label}
                                                    <ChevronDown
                                                        className={cn(
                                                            'h-4 w-4 text-slate-400 transition-transform duration-200',
                                                            mobileOpenDropdown ===
                                                                link.label &&
                                                                'rotate-180 text-[oklch(0.579_0.191_252)]',
                                                        )}
                                                        aria-hidden="true"
                                                    />
                                                </button>
                                                {mobileOpenDropdown ===
                                                    link.label && (
                                                    <div className="mt-1 space-y-0.5 border-l border-slate-200 pl-4">
                                                        {link.dropdownItems.map(
                                                            (item) => (
                                                                <a
                                                                    key={
                                                                        item.label
                                                                    }
                                                                    href={
                                                                        item.href
                                                                    }
                                                                    className="block rounded-md px-3 py-2 text-sm text-slate-600 transition hover:bg-[oklch(0.725_0.175_55)]/12 hover:text-[oklch(0.579_0.191_252)]"
                                                                >
                                                                    {item.label}
                                                                </a>
                                                            ),
                                                        )}
                                                    </div>
                                                )}
                                            </>
                                        ) : (
                                            <a
                                                href={link.href}
                                                className="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-[oklch(0.725_0.175_55)]/15 hover:text-[oklch(0.579_0.191_252)]"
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
            <div className="flex items-center justify-between gap-4 bg-linear-to-r from-[oklch(0.725_0.175_55)] via-[oklch(0.80_0.15_55)] to-[oklch(0.725_0.175_55)] px-4 py-1.5 md:px-6 lg:px-8">
                <button
                    type="button"
                    id="pay-fees-btn"
                    className="shrink-0 animate-[gradient-slide_2.5s_linear_infinite] rounded-md bg-[linear-gradient(110deg,oklch(0.579_0.191_252),oklch(0.70_0.15_252),oklch(0.579_0.191_252))] bg-[length:200%_100%] px-4 py-1 text-[11px] font-bold tracking-widest text-white uppercase shadow-sm transition hover:scale-105 active:scale-95"
                >
                    Pay Fees
                </button>
                <p className="flex-1 text-center text-xs font-semibold tracking-wide text-[oklch(30%_0.14_265)]">
                    ✦&ensp;To provide technologically inspiring environment for
                    learning&ensp;✦&ensp;Autonomous
                    Institute&ensp;✦&ensp;Established 1994&ensp;✦
                </p>
                <button
                    type="button"
                    aria-label="Search"
                    className="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-[oklch(0.579_0.191_252)] text-white shadow-[0_0_10px_oklch(0.579_0.191_252)] transition hover:scale-105 active:scale-95 sm:h-8 sm:w-8"
                >
                    <Search className="h-4 w-4" />
                </button>
            </div>
        </header>
    );
}
