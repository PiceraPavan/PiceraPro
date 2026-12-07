import { HeroSlider } from "@/features/home/components/HeroSlider";
import { ServiceShowcase } from "@/features/home/components/ServiceShowcase";
import { PricingSection } from "./components/PricingSection";
import { GENERAL_SERVICES_CONFIG } from "@/config/services";

import { ServicesPageConfig } from "@/types/services";

export { MegaMenu as ServicesMegaMenu } from "./MegaMenu";

interface ServicesPageProps {
  config?: ServicesPageConfig;
}

export default function ServicesPage({ config = GENERAL_SERVICES_CONFIG }: ServicesPageProps) {
  const { heroSlides, overview, showcase, pricing } = config;

  return (
    <main className="flex flex-col">
      <HeroSlider slides={heroSlides} />
    

      <ServiceShowcase 
        title={overview.title} 
        description={overview.content}
        items={showcase} 
      />
      
      <PricingSection 
        title={pricing.title} 
        description={pricing.description} 
        plans={pricing.plans} 
      />
    </main>
  );
}
