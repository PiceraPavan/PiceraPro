import { ImageComparison } from "@/components/ImageComparison";
import { BrandButton } from "@/components/ui/button";
import { cn } from "@/lib/utils";
import { ArrowRight01Icon } from "@hugeicons/core-free-icons";
import Link from "next/link";

export function ServicesSection() {
  const comparisonData = [
    {
      before: "/services/real-estate-photo/real-estate-photo-1-before.webp",
      after: "/services/real-estate-photo/real-estate-photo-1-after.webp",
      title: "Real Estate Enhancement",
      category: "Property Marketing",
    },
    {
      before: "/services/wedding/wedding-6-before.webp",
      after: "/services/wedding/wedding-6-after.webp",
      title: "Cinematic Wedding Retouching",
      category: "Event Photography",
    },
    {
      before: "/services/restoration/restoration-8-before.webp",
      after: "/services/restoration/restoration-8-after.webp",
      title: "Historical Photo Restoration",
      category: "Memory Preservation",
    },
  ];

  return (
    <section className="py-10 md:py-20 lg:py-25 bg-background relative overflow-hidden">
      <div className="max-w-390 mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col items-start lg:flex-row lg:items-end justify-between gap-4 lg:gap-8 mb-8 lg:mb-10">
          <div className="max-w-2xl">
            <h1 className="text-4xl md:text-6xl font-bold tracking-tight mb-6">
              Precision Edits, <br />
              <span className="text-primary">Stunning Results.</span>
            </h1>
            <p className="text-muted-foreground text-lg leading-relaxed">
              Experience the transformation. Slide to see how we elevate raw
              captures into professional masterpieces.
            </p>
          </div>
          <BrandButton icon={ArrowRight01Icon}>
            <Link href="/gallery">Explore Gallery</Link>
          </BrandButton>
        </div>

        {/* Comparisons Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-10 md:mb-1">
          {comparisonData.map((item, idx) => (
            <div
              key={idx}
              className={cn(
                "relative group animate-in fade-in zoom-in duration-700 delay-200",
              )}
            >
              <div className="absolute -inset-4 bg-primary/5 rounded-[2.5rem] blur-2xl group-hover:bg-primary/10 transition-colors" />
              <ImageComparison
                beforeImage={item.before}
                afterImage={item.after}
                beforeAlt={`${item.title} - Before professional editing`}
                afterAlt={`${item.title} - After high-end retouching`}
              />
            </div>
          ))}
        </div>

        {/* Other Services Mini Grid */}
        {/* <div className="pt-24 border-t border-border/50">
          <div className="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
            {services.map((service, idx) => (
              <Link 
                key={idx}
                href={service.href}
                className="p-6 rounded-2xl border border-border bg-card/50 hover:bg-card hover:border-primary/30 hover:shadow-lg transition-all group"
              >
                <div className="size-10 rounded-xl bg-primary/5 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                  <Icon icon={Image01Icon} className="w-5 h-5 text-primary/60" />
                </div>
                <h4 className="text-sm font-bold leading-tight">{service.label}</h4>
              </Link>
            ))}
          </div>
        </div> */}
      </div>
    </section>
  );
}
