"use client";
import Link from "next/link";
import { ImageComparison } from "@/components/ImageComparison";
import { cn } from "@/lib/utils";

interface ShowcaseItemProps {
  id?: string;
  title: string;
  price: string;
  description: string;
  includes: string[];
  before: string;
  after: string;
  isReversed?: boolean;
  hideViewMore?: boolean;
  href?: string;
}

import { SERVICES_LIST } from "@/config/services";
import { BrandButton } from "@/components/ui/button";
import { ChevronRight } from "@hugeicons/core-free-icons";

// Convert SERVICES_LIST to showcase items format for default prop
const DEFAULT_SHOWCASE_ITEMS: ShowcaseItemProps[] = SERVICES_LIST.filter(
  (s) => s.showcase && s.showcase.length > 0,
).map((s, index) => ({
  ...s.showcase[0], // Take the first showcase item from each service
  id: s.id, // Ensure the ID matches the service ID for the "View More" link
  isReversed: index % 2 !== 0, // Alternate sides
}));

function ShowcaseItem({
  id,
  title,
  price,
  description,
  includes,
  before,
  after,
  isReversed,
  hideViewMore,
}: ShowcaseItemProps) {
  return (
    <div
      id={id}
      className="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-16 items-center py-10 scroll-mt-24"
    >
      {/* Content Side */}
      <div
        className={cn(
          // "space-y-2 md:space-y-4 lg:space-y-8 animate-in fade-in slide-in-from-bottom-8 duration-700 text-start",
          "flex flex-col h-full justify-between items-start text-start",
          isReversed ? "lg:order-2" : "",
        )}
      >
        <div className="space-y-4">
          <h3 className="text-3xl md:text-4xl lg:text-4xl font-bold text-foreground tracking-tight">
            {title}
          </h3>
          {/* Mobile */}
          <div
            className={cn(
              "relative lg:hidden group animate-in fade-in zoom-in duration-700 delay-200",
              isReversed ? "lg:order-1" : "",
            )}
          >
            <div className="absolute -inset-4 bg-primary/5 rounded-[2.5rem] blur-2xl group-hover:bg-primary/10 transition-colors" />
            <ImageComparison
              beforeImage={before}
              afterImage={after}
              aspectRatio="aspect-3/2"
              className="relative z-10 shadow-2xl rounded-[2rem] border-white/10"
              beforeAlt={`${title} - Before editing`}
              afterAlt={`${title} - Professionally retouched result`}
            />
          </div>
          <p
            className="text-lg leading-relaxed text-justify text-muted-foreground whitespace-pre-line"
          >
            <strong className="font-semibold text-xl">
              Only {price} per photo.
            </strong>{" "}
            {description}
          </p>
          <div className="space-y-4">
            <h4 className="text-xl font-bold text-foreground/90">
              {title} services include:
            </h4>
            <ul className="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-1 md:gap-y-3">
              {includes.map((item, idx) => (
                <li key={idx} className="flex items-center gap-3">
                  <div className="size-2 rounded-full bg-primary/60" />
                  <span className="text-muted-foreground font-medium text-sm">
                    {item}
                  </span>
                </li>
              ))}
            </ul>
          </div>
        </div>

        {!hideViewMore && (
          <div className="pt-4">
            <BrandButton icon={ChevronRight}>
              <Link href={`/services/${id}`}>View More</Link>
            </BrandButton>
          </div>
        )}
      </div>

      {/* Comparison Side Desktop */}
      <div
        className={cn(
          "relative hidden lg:block group animate-in fade-in zoom-in duration-700 delay-200",
          isReversed ? "lg:order-1" : "",
        )}
      >
        <div className="absolute -inset-4 bg-primary/5 rounded-[2.5rem] blur-2xl group-hover:bg-primary/10 transition-colors" />
        <ImageComparison
          beforeImage={before}
          afterImage={after}
          aspectRatio="aspect-3/2"
          className="relative z-10 shadow-2xl rounded-[2rem] border-white/10"
          beforeAlt={`${title} - Original version`}
          afterAlt={`${title} - After high-end photo retouching`}
        />
      </div>
    </div>
  );
}

interface ServiceShowcaseProps {
  title?: string;
  description?: string;
  items?: ShowcaseItemProps[];
}

export function ServiceShowcase({
  title = "Photo Editing & Video Editing Services:",
  description,
  items = DEFAULT_SHOWCASE_ITEMS,
}: ServiceShowcaseProps) {
  return (
    <section id="main-content" className="w-full py-16 bg-background">
      <div className="max-w-390 mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 className="text-3xl md:text-5xl font-bold mb-4 tracking-tight text-foreground/90 uppercase">
        {title}
        </h2>
        {description && (
          <p className="max-w-2xl mx-auto text-muted-foreground text-lg mb-12 whitespace-pre-line">
            {description}
          </p>
        )}

        <div className="flex flex-col">
          {items.map((item, index) => (
            <ShowcaseItem key={index} {...item} hideViewMore={false} />
          ))}
        </div>

        <div className="mt-20 pt-10 border-t border-border/50">
          <p className="text-xl md:text-2xl font-medium text-muted-foreground italic max-w-4xl mx-auto">
            &quot;Be sure that our professional photography retouchers will
            follow your photo editing guidelines to create a digital masterpiece
            for your clients.&quot;
          </p>
        </div>
      </div>
    </section>
  );
}
