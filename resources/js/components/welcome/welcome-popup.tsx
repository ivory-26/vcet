import { useState, useEffect } from 'react';
import { motion, AnimatePresence } from 'motion/react';
import { X } from 'lucide-react';

import aicteBanner from '../../../../images/popup/AICTE-Pamphlet_page-0001.jpg.jpeg';
import placementBanner from '../../../../images/popup/1cr-placement.jpeg';

export function WelcomePopup() {
    const [isOpen, setIsOpen] = useState(false);

    useEffect(() => {
        // Delay slightly for dramatic effect on load
        const timer = setTimeout(() => {
            setIsOpen(true);
        }, 500);
        return () => clearTimeout(timer);
    }, []);

    // Block body scrolling when the popup is open
    useEffect(() => {
        if (isOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }

        return () => {
            document.body.style.overflow = '';
        };
    }, [isOpen]);

    const handleClose = () => {
        setIsOpen(false);
    };

    return (
        <AnimatePresence>
            {isOpen && (
                <div className="fixed inset-0 z-[100] flex items-center justify-center px-4 py-8">
                    {/* Blurred backdrop */}
                    <motion.div
                        initial={{ opacity: 0 }}
                        animate={{ opacity: 1 }}
                        exit={{ opacity: 0 }}
                        transition={{ duration: 0.3 }}
                        className="absolute inset-0 bg-white/20 backdrop-blur-xl"
                        onClick={handleClose}
                    />

                    {/* Popup Container */}
                    <motion.div
                        initial={{ opacity: 0, scale: 0.95, y: 20 }}
                        animate={{ opacity: 1, scale: 1, y: 0 }}
                        exit={{ opacity: 0, scale: 0.95, y: -20 }}
                        transition={{
                            duration: 0.4,
                            type: 'spring',
                            bounce: 0.3,
                        }}
                        className="relative z-10 flex max-h-full w-full max-w-4xl flex-col outline-none"
                    >
                        {/* Close Button - Floats top right over the images */}
                        <div className="absolute -top-3 -right-3 z-50 md:-top-4 md:-right-4">
                            <button
                                onClick={handleClose}
                                className="flex h-10 w-10 items-center justify-center rounded-full bg-white/80 text-black shadow-xl backdrop-blur-md transition-transform hover:scale-110 hover:bg-white"
                                aria-label="Close popup"
                            >
                                <X size={24} />
                            </button>
                        </div>

                        {/* Images Scrollable Area */}
                        <div
                            className="scrollbar-hide flex flex-col gap-4 overflow-y-auto rounded-xl perspective-[1000px]"
                            style={{
                                msOverflowStyle: 'none',
                                scrollbarWidth: 'none',
                            }}
                        >
                            <style>{`
                                .scrollbar-hide::-webkit-scrollbar {
                                    display: none;
                                }
                            `}</style>

                            <img
                                src={placementBanner}
                                alt="1 Crore Placement"
                                className="w-full rounded-lg object-cover shadow-2xl"
                                loading="eager"
                            />
                            <img
                                src={aicteBanner}
                                alt="AICTE Pamphlet"
                                className="w-full rounded-lg object-cover shadow-2xl"
                                loading="eager"
                            />
                        </div>
                    </motion.div>
                </div>
            )}
        </AnimatePresence>
    );
}
