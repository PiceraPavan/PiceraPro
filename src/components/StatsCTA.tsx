import Image from "next/image";
import Link from "next/link";
import { Button } from "./ui/button";

export default function StatsCTA() {
  const stats = [
    {
      number: "100+",
      label: "Project Done",
      description:
        "We successfully completed every project, delivering all features and functionalities as planned. We look forward to future opportunities for collaboration and innovation.",
      align: "left",
    },
    {
      number: "100+",
      label: "Happy Client",
      description:
        "We're thrilled to hear from our happy clients! It's rewarding to know our work has exceeded your expectations, and we look forward to continuing our successful partnerships.",
      align: "right",
    },
  ];

  return (
    <section className="py-24 bg-white overflow-hidden">
      <div className="mx-auto max-w-390 px-4 sm:px-6 lg:px-8">
        <div className="flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-8">
          {/* Left Stat */}
          <div className="lg:w-1/4 text-center lg:text-left space-y-4">
            <h2 className="text-6xl md:text-7xl font-bold tracking-tight text-primary">
              {stats[0].number}
            </h2>
            <div className="space-y-4">
              <p className="text-lg font-bold text-foreground/80 uppercase tracking-wider">
                {stats[0].label}
              </p>
              <p className="text-muted-foreground text-sm leading-relaxed max-w-xs mx-auto lg:mx-0">
                {stats[0].description}
              </p>
            </div>
          </div>

          {/* Center Image Cluster */}
          <div className="relative flex items-center justify-center lg:w-1/2 h-[350px] md:h-[450px]">
            {/* Left Back Oval */}
            <div className="absolute -left-12 md:left-12 w-32 md:w-56 aspect-[3/4] rounded-full overflow-hidden border-2 border-primary/20 -rotate-30 md:-rotate-12 z-0">
              <Image
                src="/services/wedding/wedding-1-after.webp"
                alt="Wedding highlight"
                fill
                className="object-cover opacity-60 md:opacity-100"
                sizes="(max-width: 768px) 140px, 300px"
              />
            </div>

            {/* Right Back Oval */}
            <div className="absolute -right-12 md:right-12 w-32 md:w-56 aspect-[3/4] rounded-full overflow-hidden border-2 border-primary/20 rotate-24 md:rotate-12 z-0">
              <Image
                src="/services/real-estate-photo/real-estate-photo-1-after.webp"
                alt="Real estate highlight"
                fill
                className="object-cover opacity-60 md:opacity-100"
                sizes="(max-width: 768px) 140px, 300px"
              />
            </div>

            {/* Main Center Oval */}
            <div className="relative w-40 md:w-64 aspect-[3/4] rounded-[6rem] md:rounded-[10rem] overflow-hidden border-[8px] md:border-[12px] border-white shadow-2xl z-10 ring-1 ring-primary/10">
              <Image
                src="/services/portrait/portrait-1-after.webp"
                alt="Main photographer highlight"
                fill
                className="object-cover"
                sizes="(max-width: 768px) 180px, 400px"
              />
            </div>

            {/* Decorative Red Rings */}
            <div className="absolute inset-0 pointer-events-none">
              <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[95%] h-[95%] border border-primary/10 rounded-full scale-110" />
              <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[90%] h-[90%] border border-primary/5 rounded-full scale-125" />
            </div>
          </div>

          {/* Right Stat */}
          <div className="lg:w-1/4 text-center lg:text-right space-y-4">
            <h2 className="text-6xl md:text-7xl font-bold tracking-tight text-primary">
              {stats[1].number}
            </h2>
            <div className="space-y-4">
              <p className="text-lg font-bold text-foreground/80 uppercase tracking-wider">
                {stats[1].label}
              </p>
              <p className="text-muted-foreground text-sm leading-relaxed max-w-xs mx-auto lg:ml-auto lg:mr-0">
                {stats[1].description}
              </p>
            </div>
          </div>
        </div>

        {/* Bottom Button (CTA) */}
        <div className="mt-14 flex justify-center">
          <Button className="py-5 px-7 bg-slate-950 text-white rounded-3xl hover:bg-slate-800" variant={"secondary"}>
            <Link href="/services" className="text-xl">Order Now</Link>
          </Button>
        </div>
      </div>
    </section>
  );
}
