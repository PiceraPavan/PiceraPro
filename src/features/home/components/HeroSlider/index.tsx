"use client";

import { cn } from "@/lib/utils";
import Image from "next/image";
import { useCallback, useEffect, useState } from "react";
import { Controls } from "./Controls";

const SAMPLE_SLIDES = [
  {
    image: "/banner/Wedding-Banner-2400x740-1.webp",
    description: "removed camera guy from the background of the photo",
    title: "Premium Retouching",
  },
  {
    image: "/banner/Photo-Banner-2400x740-4.webp",
    description:
      "edited the office group photo replaced the location in the office",
    title: "Photo Manipulation",
  },
  {
    image: "/banner/Jwellery-Banner-2400x740-7.webp",
    description: "Purple necklace product retouch for the product display",
    title: "Jwellery Banner",
  },
  {
    image: "/banner/Manipulation-Banner-2400x740-2.webp",
    description:
      "edited the office group photo replaced the location in the office",
    title: "Photo Manipulation Grade",
  },
  {
    image: "/banner/Product-Banner-2400x740-1.webp",
    description: "Bacon egg pickel photo edited",
    title: "Product Photo Editing",
  },
];

interface HeroSlide {
  image: string;
  title: string;
  description: string;
}

interface HeroSliderProps {
  slides?: HeroSlide[];
}

export const HeroSlider = ({ slides = SAMPLE_SLIDES }: HeroSliderProps) => {
  const [current, setCurrent] = useState(0);

  const nextSlide = useCallback(() => {
    setCurrent((prev) => (prev + 1) % slides.length);
  }, [slides.length]);

  const prevSlide = useCallback(() => {
    setCurrent((prev) => (prev - 1 + slides.length) % slides.length);
  }, [slides.length]);

  useEffect(() => {
    const timer = setInterval(nextSlide, 6000);
    return () => clearInterval(timer);
  }, [nextSlide, current]);

  return (
    <section className="relative w-full bg-background overflow-hidden border-b-2 border-b-primary z-10">
      <div className="relative group w-full aspect-27/9 md:aspect-10/3 overflow-hidden">
        {/* Slides */}
        <div className="relative w-full h-full">
          {slides.map((slide, index) => (
            <div
              key={index}
              className={cn(
                "absolute inset-0 transition-all duration-1000 ease-in-out",
                index === current
                  ? "opacity-100 scale-100 z-10"
                  : "opacity-0 scale-105 z-0",
              )}
            >
              <Image
                src={slide.image}
                alt={slide.title}
                aria-description={slide.description}
                fill
                priority={index === 0}
                className="object-cover"
                sizes="100vw"
              />
              <div className="absolute inset-0 " />
              {/* Subtle overlay for better text contrast */}
            </div>
          ))}
        </div>

        {/* Controls */}
        <Controls onNext={nextSlide} onPrev={prevSlide} />

        {/* Indicators */}
        <div className="absolute bottom-2 md:bottom-10 left-1/2 -translate-x-1/2 flex gap-3 z-40">
          {slides.map((_, i) => (
            <button
              key={i}
              onClick={() => setCurrent(i)}
              className={cn(
                "h-2 rounded-full transition-all duration-500",
                i === current
                  ? "w-12 bg-slate-200"
                  : "w-2 bg-slate-600/70 hover:bg-white/70",
              )}
              aria-label={`Go to slide ${i + 1}`}
            />
          ))}
        </div>
      </div>
    </section>
  );
};
