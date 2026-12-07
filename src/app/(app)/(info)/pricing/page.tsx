import { AdditionalServices } from "@/components/AdditionalServices";
import { PricingProcess } from "@/components/PricingProcess";
import GuarrentedSuccess from "@/features/pricing/components/GuarrentedSuccess";
import { PricingHero } from "@/features/pricing/components/PricingHero";
import { PricingTiers } from "@/features/pricing/components/PricingTiers";
import { PricingNotice } from "@/features/pricing/components/PricingNotice";
import { constructMetadata } from "@/seo/config";

export const metadata = constructMetadata({
  title: "Service Pricing",
  description:
    "Transparent and competitive pricing for professional photo retouching. Starting from $0.25 for color correction and $2.50 for basic retouching.",
  keywords: [
    "photo retouching price",
    "editing service cost",
    "affordable retouching",
  ],
});

export default function PricingPage() {
  return (
    <main className="bg-white min-h-screen">
      {/* Hero Section */}
      <PricingHero />

      {/* Pricing Tiers Section */}
      <PricingTiers />
      <AdditionalServices />

      {/* Instructions & Disclaimer */}
      <PricingNotice />


      {/* <PricingProcess /> */}
      {/* Guarantees Section */}
      <GuarrentedSuccess />
    </main>
  );
}
