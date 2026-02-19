import { Camera } from 'lucide-react';

const galleryImages = [
    { src: 'https://images.unsplash.com/photo-1562774053-701939374585?w=800&h=600&fit=crop', caption: 'Campus Aerial View' },
    { src: 'https://images.unsplash.com/photo-1523050854058-8df90110c476?w=800&h=600&fit=crop', caption: 'Research Labs' },
    { src: 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=800&h=600&fit=crop', caption: 'Graduation Day' },
    { src: 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=800&h=600&fit=crop', caption: 'Student Workshop' },
    { src: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=800&h=600&fit=crop', caption: 'Team Collaboration' },
    { src: 'https://images.unsplash.com/photo-1559223607-a43c990c692c?w=800&h=600&fit=crop', caption: 'Sports Festival' },
];

export function GallerySection() {
    return (
        <section id="gallery" className="bg-white py-16 lg:py-20">
            <div className="mx-auto max-w-[1340px] px-4 md:px-6 lg:px-8">
                <div className="mb-10 flex items-center gap-2">
                    <span className="h-10 w-1.5 rounded-full bg-gradient-to-b from-[oklch(85.2%_0.199_91.936)] to-[oklch(75%_0.18_92)]" />
                    <div>
                        <h2 className="font-display text-4xl font-bold text-[oklch(37.9%_0.146_265.522)] lg:text-5xl">Gallery</h2>
                        <p className="mt-1 text-sm text-slate-500">A glimpse into life at VCET</p>
                    </div>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    {galleryImages.map((image, index) => (
                        <article
                            key={index}
                            className={`img-zoom group relative overflow-hidden rounded-2xl border border-slate-100 bg-slate-50 shadow-lg shadow-slate-100/50 ${
                                index === 0 ? 'sm:col-span-2 sm:row-span-2' : ''
                            }`}
                        >
                            <img
                                src={image.src}
                                alt={image.caption}
                                width={800}
                                height={600}
                                loading="lazy"
                                className={`w-full object-cover ${index === 0 ? 'h-full min-h-[280px]' : 'h-56'}`}
                            />
                            {/* Hover overlay */}
                            <div className="absolute inset-0 flex items-end bg-gradient-to-t from-[oklch(20%_0.12_265)]/70 via-transparent to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100">
                                <div className="flex w-full items-center gap-2.5 p-5">
                                    <div className="flex h-8 w-8 items-center justify-center rounded-lg bg-[oklch(85.2%_0.199_91.936)] shadow-md">
                                        <Camera className="h-4 w-4 text-[oklch(25%_0.14_265)]" />
                                    </div>
                                    <p className="text-sm font-semibold text-white">{image.caption}</p>
                                </div>
                            </div>
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
