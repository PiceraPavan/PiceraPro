import React from "react";
import { Service } from "@/types/services";
import { ImageComparison } from "@/components/ImageComparison";
import { cn } from "@/lib/utils";

interface GallerySectionProps {
  service: Service;
}

export function GallerySection({ service }: GallerySectionProps) {
  if (!service.gallery || service.gallery.length === 0) return null;

  const title = service.galleryTitle || service.title;
  const price = service.galleryPrice || service.pricing?.plans[0]?.price || service.showcase[0]?.price || "";

  return (
    <section id={service.id} className="py-12 border-t border-border/20 first:border-t-0">
      <div className="mb-10">
        <h2 className="text-2xl font-bold text-[#333]">
          {title} Examples: <span className="font-normal text-[#666]">US {price} per picture</span>
        </h2>
        {service.galleryDescription && (
          <p className="mt-2 text-[#666] max-w-3xl">{service.galleryDescription}</p>
        )}
      </div>

      <div
        className={cn(
          "grid gap-8",
          service.gallery.length <= 4 ? "grid-cols-1 md:grid-cols-2" : "grid-cols-1 md:grid-cols-2 lg:grid-cols-3"
        )}
      >
        {service.gallery.map((item) => (
          <div key={item.id} className="group space-y-3">
            <div className="relative overflow-hidden rounded-xl border border-border/40 shadow-sm">
              <ImageComparison 
                beforeImage={item.before} 
                afterImage={item.after} 
                aspectRatio={item.aspectRatio}
                className="w-full"
              />
            </div>
            <div className="px-1">
              <h3 className="font-bold text-lg text-[#333]">{item.title}</h3>
            </div>
          </div>
        ))}
      </div>
    </section>
  );
}
