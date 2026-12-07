
import { TESTIMONIALS } from "../../config/testimonials";
import { TestimonialCard } from "./TestimonialCard";

export function TestimonialGrid() {
  const col1 = [TESTIMONIALS[0], TESTIMONIALS[3], TESTIMONIALS[6]];
  const col2Featured = TESTIMONIALS[1];
  const col2Remaining = [TESTIMONIALS[4], TESTIMONIALS[7], TESTIMONIALS[10]];
  const col3 = [TESTIMONIALS[2], TESTIMONIALS[5], TESTIMONIALS[8]];

  // Mobile Marquee rows
  const row1 = TESTIMONIALS.slice(0, 4);
  const row2 = TESTIMONIALS.slice(4, 8);
  const row3 = TESTIMONIALS.slice(8, 12);

  return (
    <div className="relative">
      {/* Mobile Unique Layout (Marquees) */}
      <div className="md:hidden flex flex-col gap-4 overflow-hidden py-4">
        {/* Row 1 - Left */}
        <div className="flex w-fit animate-marquee-left gap-4 hover:pause-on-hover" style={{ "animationDuration": "25s" }}>
          {[...row1, ...row1].map((t, i) => (
            <div key={i} className="w-[280px] shrink-0">
              <TestimonialCard testimonial={t} />
            </div>
          ))}
        </div>

        {/* Row 2 - Right */}
        <div className="flex w-fit animate-marquee-right gap-4 hover:pause-on-hover" style={{ "animationDuration": "30s" }}>
          {[...row2, ...row2].map((t, i) => (
            <div key={i} className="w-[280px] shrink-0">
              <TestimonialCard testimonial={t} />
            </div>
          ))}
        </div>

        {/* Row 3 - Left */}
        <div className="flex w-fit animate-marquee-left gap-4 hover:pause-on-hover" style={{ "animationDuration": "28s" }}>
          {[...row3, ...row3].map((t, i) => (
            <div key={i} className="w-[280px] shrink-0">
              <TestimonialCard testimonial={t} />
            </div>
          ))}
        </div>

        {/* Subtle Fade Overlays for Mobile */}
        <div className="absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-background to-transparent z-10 pointer-events-none" />
        <div className="absolute inset-y-0 right-0 w-16 bg-gradient-to-l from-background to-transparent z-10 pointer-events-none" />
      </div>

      {/* Desktop Grid Layout */}
      <div className="hidden md:grid grid-cols-2 lg:grid-cols-3 gap-6">
        {/* Column 1 */}
        <div className="flex flex-col gap-6">
          {col1.map((t, i) => t && <TestimonialCard key={i} testimonial={t} />)}
        </div>

        {/* Column 2 - Center (Featured at top) */}
        <div className="flex flex-col gap-6">
          {col2Featured && <TestimonialCard testimonial={col2Featured} featured />}
          {col2Remaining.map((t, i) => t && <TestimonialCard key={i} testimonial={t} />)}
        </div>

        {/* Column 3 */}
        <div className="flex flex-col gap-6">
          {col3.map((t, i) => t && <TestimonialCard key={i} testimonial={t} />)}
        </div>
      </div>
    </div>
  );
}
