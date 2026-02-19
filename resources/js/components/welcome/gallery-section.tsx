export function GallerySection() {
    const images = [
        'https://images.unsplash.com/photo-1562774053-701939374585?w=700&h=500&fit=crop',
        'https://images.unsplash.com/photo-1523050854058-8df90110c476?w=700&h=500&fit=crop',
        'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=700&h=500&fit=crop',
        'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=700&h=500&fit=crop',
        'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=700&h=500&fit=crop',
        'https://images.unsplash.com/photo-1559223607-a43c990c692c?w=700&h=500&fit=crop',
    ];

    return (
        <section id="gallery" className="bg-slate-50 py-12">
            <div className="mx-auto max-w-[1280px] px-4 md:px-6 lg:px-8">
                <h2 className="mb-8 flex items-center gap-3 text-4xl font-semibold text-[oklch(37.9%_0.146_265.522)]">
                    <span className="h-8 w-1 rounded-full bg-[oklch(85.2%_0.199_91.936)]" />
                    Gallery
                </h2>
                <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    {images.map((image, index) => (
                        <article
                            key={index}
                            className={`overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ${
                                index === 0 ? 'sm:col-span-2 sm:row-span-2' : ''
                            }`}
                        >
                            <img
                                src={image}
                                alt={`VCET gallery ${index + 1}`}
                                width={700}
                                height={500}
                                loading="lazy"
                                className="h-full min-h-[185px] w-full object-cover"
                            />
                        </article>
                    ))}
                </div>
            </div>
        </section>
    );
}
