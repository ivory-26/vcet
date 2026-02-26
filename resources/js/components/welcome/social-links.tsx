import { Facebook, Instagram, Linkedin, Youtube } from 'lucide-react';
import { useState } from 'react';

const socials = [
    {
        name: 'Facebook',
        icon: Facebook,
        url: 'https://www.facebook.com/vcet.vasai.50/',
        color: 'bg-[#1877F2]',
    },
    {
        name: 'Instagram',
        icon: Instagram,
        url: 'https://www.instagram.com/official.vcet/',
        color: 'bg-gradient-to-tr from-[#f09433] via-[#e6683c] to-[#bc1888]',
    },
    {
        name: 'LinkedIn',
        icon: Linkedin,
        url: 'https://www.linkedin.com/school/vcetvasai/',
        color: 'bg-[#0A66C2]',
    },
    {
        name: 'YouTube',
        icon: Youtube,
        url: 'https://www.youtube.com/@vcet-vasai881',
        color: 'bg-[#FF0000]',
    },
];

export function SocialLinks() {
    const [hoveredIndex, setHoveredIndex] = useState<number | null>(null);

    return (
        <div 
            className="flex items-center"
            onMouseLeave={() => setHoveredIndex(null)}
        >
            {socials.map((social, index) => {
                const Icon = social.icon;
                
                // Calculate distance from currently hovered icon
                const distance = hoveredIndex !== null ? Math.abs(index - hoveredIndex) : 0;
                // Base delay for the wave propagation
                const delayMs = hoveredIndex !== null ? distance * 75 : 0;
                
                const isAnyHovered = hoveredIndex !== null;

                const roundedClass = `${index === 0 ? 'rounded-l-lg' : ''} ${index === socials.length - 1 ? 'rounded-r-lg' : ''}`;
                const borderClass = `border-y border-r ${index === 0 ? 'border-l' : ''} border-[oklch(0.15_0.15_252)]/10`;
                const colorBorderClass = `border-y border-r ${index === 0 ? 'border-l' : ''} border-transparent`;

                return (
                    <a
                        key={social.name}
                        href={social.url}
                        target="_blank"
                        rel="noopener noreferrer"
                        onMouseEnter={() => setHoveredIndex(index)}
                        className={`relative block h-10 w-12 shrink-0 outline-none ${roundedClass}`}
                        style={{ perspective: '1000px' }}
                        aria-label={social.name}
                    >
                        {/* 3D Cube Container */}
                        <div 
                            className="absolute inset-0 w-full h-full"
                            style={{ 
                                transformStyle: 'preserve-3d',
                                transition: 'transform 600ms cubic-bezier(0.34, 1.56, 0.64, 1)',
                                transform: isAnyHovered ? 'translateZ(-20px) rotateX(90deg)' : 'translateZ(-20px) rotateX(0deg)',
                                transitionDelay: `${delayMs}ms`,
                            }}
                        >
                            {/* Front Face: B&W state */}
                            <div 
                                className={`absolute inset-0 flex items-center justify-center bg-[oklch(0.96_0.01_252)] text-[oklch(0.15_0.15_252)] ${roundedClass} ${borderClass}`}
                                style={{ 
                                    transform: 'rotateX(0deg) translateZ(20px)',
                                    backfaceVisibility: 'hidden'
                                }}
                            >
                                <Icon className="h-[18px] w-[18px]" />
                            </div>

                            {/* Bottom Face: Colored state */}
                            <div
                                className={`absolute inset-0 flex items-center justify-center text-white ${social.color} ${roundedClass} ${colorBorderClass}`}
                                style={{ 
                                    transform: 'rotateX(-90deg) translateZ(20px)',
                                    backfaceVisibility: 'hidden'
                                }}
                            >
                                <Icon className="h-[18px] w-[18px]" />
                            </div>
                        </div>
                    </a>
                );
            })}
        </div>
    );
}
