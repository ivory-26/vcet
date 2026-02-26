import { useScroll, useTransform, motion } from 'motion/react';
import { useRef } from 'react';

const aboutText =
    "Vidyavardhini's College of Engineering and Technology (VCET) is driven by a profound commitment to excellence in education. We are dedicated to unearthing the true potential of every student, empowering them with cutting-edge technical knowledge and the vision to build an innovative future.";

export function AboutSection() {
    const containerRef = useRef<HTMLDivElement>(null);
    const { scrollYProgress } = useScroll({
        target: containerRef,
        offset: ['start 85%', 'center 45%'],
    });

    const words = aboutText.split(' ');

    return (
        <section
            id="about"
            className="relative z-10 w-full py-24 sm:py-32 lg:py-40"
        >
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                <p
                    ref={containerRef}
                    className="mx-auto max-w-5xl text-center text-3xl leading-tight font-bold tracking-tight text-[oklch(0.15_0.15_252)] sm:text-4xl lg:text-5xl xl:text-6xl"
                >
                    {words.map((word, i) => {
                        const start = i / words.length;
                        const end = start + 1 / words.length;
                        return (
                            <span key={i}>
                                <Word
                                    progress={scrollYProgress}
                                    range={[start, end]}
                                >
                                    {word}
                                </Word>
                                {i < words.length - 1 ? ' ' : ''}
                            </span>
                        );
                    })}
                </p>
            </div>
        </section>
    );
}

function Word({
    children,
    progress,
    range,
}: {
    children: string;
    progress: any;
    range: [number, number];
}) {
    const opacity = useTransform(progress, range, [0, 1]);
    return (
        <span className="relative inline-block">
            <span className="absolute opacity-20">{children}</span>
            <motion.span style={{ opacity }} className="relative text-inherit">
                {children}
            </motion.span>
        </span>
    );
}
