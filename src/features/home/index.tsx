import { HeroSlider } from "./components/HeroSlider";
import { FeaturesSection } from "./components/FeaturesSection";
import { AboutSection } from "./components/AboutSection";
import { MissionSection } from "./components/MissionSection";
import { ServicesSection } from "./components/ServicesSection";
import { ServiceShowcase } from "./components/ServiceShowcase";
import { HowItWorks } from "./components/HowItWorks";
import { TestimonialsSection } from "./components/Testimonials";
import StatsCTA from "@/components/StatsCTA";

export default function Home() {
  return (
    <main className="flex flex-col">
      <HeroSlider />
      <ServiceShowcase />
      <FeaturesSection />
      <ServicesSection />
      <MissionSection />
      <HowItWorks />
      <TestimonialsSection />
      <AboutSection />
      <StatsCTA />
    </main>
  );
}
