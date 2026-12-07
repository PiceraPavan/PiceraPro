import { SERVICES_LIST } from "@/config/services";
import { GallerySection } from "@/features/gallery/components/GallerySection";
import Link from "next/link";
import { constructMetadata } from "@/seo/config";

export const metadata = constructMetadata({
  title: "Before & After Gallery | Retouching Portfolio",
  description: "Explore our professional photo retouching gallery. See high-quality before and after examples of portrait beauty, wedding, real estate, and product photo editing.",
  keywords: ["photo retouching gallery", "before and after photos", "retouching portfolio", "photoshop examples"],
});

export default function GalleryPage() {
  const servicesWithGallery = SERVICES_LIST.filter(s => s.gallery && s.gallery.length > 0);

  return (
    <div className="flex flex-col min-h-screen">
      {/* Header Section */}
      <section className="pt-20 pb-8">
        <div className="container mx-auto px-4 text-center">
          <h1 className="text-4xl md:text-5xl font-medium text-[#333] mb-6">
            Gallery of our Work
          </h1>
          <p className="max-w-4xl mx-auto text-lg text-[#666] leading-relaxed mb-12">
            Slide the slider and see Before and After examples below, see some of our
            recent retouching work. Professional photographers all around the
            world trust us and send their photos for
            <span className="text-primary select-none px-1">
              post production photography services
            </span>
            by our highly skilled Photoshop retouchers.
          </p>
        </div>
        {/* Category Navigation */}
        <div className="container mx-auto px-4">
          <div className="flex flex-wrap justify-start items-center gap-3 md:gap-6">
            <Link
              href="/gallery"
              className="px-4 py-2 rounded-full text-base font-bold text-primary hover:bg-primary/5 transition-all"
            >
              All
            </Link>
            {servicesWithGallery.map((service) => (
              <Link
                key={service.id}
                href={`#${service.id}`}
                className="px-4 py-2 rounded-full text-base font-bold text-muted-foreground hover:text-primary hover:bg-primary/5 transition-all"
              >
                {service.title}
              </Link>
            ))}
          </div>
        </div>
      </section>

      <div className="container mx-auto px-4 pb-20">
        {servicesWithGallery.map((service) => (
          <GallerySection key={service.id} service={service} />
        ))}
      </div>
    </div>
  );
}
