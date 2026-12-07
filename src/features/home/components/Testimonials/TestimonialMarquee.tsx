import { TESTIMONIALS } from "../../config/testimonials";
import { TestimonialCard } from "./TestimonialCard";

export function TestimonialMarquee() {
  const col1 = [...TESTIMONIALS.slice(0, 5), ...TESTIMONIALS.slice(0, 5)];
  const col2 = [...TESTIMONIALS.slice(5, 10), ...TESTIMONIALS.slice(5, 10)];
  const col3 = [...TESTIMONIALS.slice(10, 15), ...TESTIMONIALS.slice(10, 15)];

  return (
    <div className="relative h-[850px] overflow-hidden group">
      {/* Masking Gradients */}
      <div className="absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-background to-transparent z-20 pointer-events-none" />
      <div className="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-background to-transparent z-20 pointer-events-none" />

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 h-full">
        {/* Column 1 - Moves Up */}
        <div className="flex flex-col gap-6 animate-marquee-up">
          {col1.map((t, i) => (
            <TestimonialCard key={`${t.id}-${i}`} testimonial={t} />
          ))}
        </div>

        {/* Column 2 - Moves Down */}
        <div className="hidden md:flex flex-col gap-6 animate-marquee-down">
          {col2.map((t, i) => (
            <TestimonialCard key={`${t.id}-${i}`} testimonial={t} />
          ))}
        </div>

        {/* Column 3 - Moves Up */}
        <div className="hidden lg:flex flex-col gap-6 animate-marquee-up">
          {col3.map((t, i) => (
            <TestimonialCard key={`${t.id}-${i}`} testimonial={t} />
          ))}
        </div>
      </div>
    </div>
  );
}
