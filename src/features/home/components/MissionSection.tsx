import Image from "next/image";
import Link from "next/link";
import { Icon } from "@/components/ui/icons";
import { ArrowRight01Icon } from "@hugeicons/core-free-icons";

export function MissionSection() {
  return (
    <section className="relative w-full py-24 md:py-32 bg-background overflow-hidden">
      {/* Subtle Grid Background */}
      <div
        className="absolute inset-0 z-0 opacity-[0.03]"
        style={{
          backgroundImage: `linear-gradient(to right, #808080 1px, transparent 1px), linear-gradient(to bottom, #808080 1px, transparent 1px)`,
          backgroundSize: "80px 80px",
        }}
      />

      <div className="mx-auto max-w-390 px-4 sm:px-6 lg:px-8 relative z-10">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
          {/* Responsive Staggered Image Grid */}
          <div className="relative h-[450px] md:h-[550px] lg:h-[600px] order-first lg:order-last">
            {/* Top Right Image */}
            <div className="absolute top-4 right-0 w-36 md:w-48 lg:w-64 aspect-[3/4] rounded-3xl overflow-hidden shadow-2xl animate-in fade-in slide-in-from-top-8 duration-1000">
              <Image
                src="/services/wedding/wedding-1-after.webp"
                alt="Wedding Edit"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 150px, 300px"
              />
            </div>

            {/* Center Main Image */}
            <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-44 md:w-56 lg:w-72 aspect-[4/5] rounded-3xl overflow-hidden shadow-2xl z-20 border-4 md:border-8 border-background animate-in fade-in zoom-in duration-1000 delay-200">
              <Image
                src="/services/portrait/portrait-1-after.webp"
                alt="Portrait Perfection"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 200px, 400px"
              />
            </div>

            {/* Bottom Left Image */}
            <div className="absolute bottom-4 left-0 w-32 md:w-44 lg:w-60 aspect-square rounded-3xl overflow-hidden shadow-2xl z-10 animate-in fade-in slide-in-from-bottom-8 duration-1000 delay-400">
              <Image
                src="/services/real-estate-photo/real-estate-photo-1-after.webp"
                alt="Real Estate"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 150px, 300px"
              />
            </div>

            {/* Bottom Right Small Image */}
            <div className="absolute bottom-12 right-6 md:right-12 w-28 md:w-36 lg:w-48 aspect-[3/2] rounded-2xl overflow-hidden shadow-xl z-30 border-2 md:border-4 border-background animate-in fade-in slide-in-from-right-8 duration-1000 delay-600">
              <Image
                src="/services/restoration/restoration-1-after.webp"
                alt="Restoration"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 120px, 250px"
              />
            </div>
          </div>

          {/* Content Side */}
          <div className="space-y-10">
            <div className="space-y-6">
              <h2 className="text-4xl md:text-5xl lg:text-7xl font-bold tracking-tight text-foreground leading-[1.1]">
                <span className="text-primary">Artistry & Precision</span>{" "}
                <br className="hidden md:block" />
                in Every Frame.
              </h2>
              <p className="text-lg md:text-xl text-muted-foreground leading-relaxed max-w-xl">
                At PicEra Pro, we don&apos;t just edit photos; we bring your
                creative vision to life. From independent photographers to
                global brands, we provide the technical mastery required to make
                every pixel count.
              </p>
            </div>

            {/* Stats Grid */}
            <div className="grid grid-cols-2 md:grid-cols-3 gap-8 py-4">
              <div>
                <p className="text-3xl font-bold text-foreground">500k+</p>
                <p className="text-muted-foreground text-[10px] font-bold uppercase tracking-widest mt-1">
                  Photos Retouched
                </p>
              </div>
              <div>
                <p className="text-3xl font-bold text-foreground">2k+</p>
                <p className="text-muted-foreground text-[10px] font-bold uppercase tracking-widest mt-1">
                  Global Clients
                </p>
              </div>
              <div className="hidden md:block">
                <p className="text-3xl font-bold text-foreground">99%</p>
                <p className="text-muted-foreground text-[10px] font-bold uppercase tracking-widest mt-1">
                  Success Rate
                </p>
              </div>
            </div>

            <div className="flex flex-wrap items-center gap-6">
              <Link
                href="/services"
                className="group flex items-center gap-2 text-foreground font-bold hover:text-primary transition-colors"
              >
                Explore Services
                <Icon
                  icon={ArrowRight01Icon}
                  className="w-5 h-5 group-hover:translate-x-1 transition-transform"
                />
              </Link>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
