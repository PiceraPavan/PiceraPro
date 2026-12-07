import { AboutHero } from "@/features/about/components/AboutHero";
import { OurStory } from "@/features/about/components/OurStory";
import { CoreValues } from "@/features/about/components/CoreValues";
import { AboutCTA } from "@/features/about/components/AboutCTA";
import { TestimonialsSection } from "@/features/home/components/Testimonials";

export default function AboutUsPage() {
  return (
    <div className="flex flex-col min-h-screen">
      <AboutHero />
      <OurStory />
      <CoreValues />
      <TestimonialsSection/>
      <AboutCTA />
    </div>
  );
}
