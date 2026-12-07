import React from "react";
import { PRICING_CONFIG } from "@/config/pricing";
import PricingCard from "@/components/PricingCard";

export const PricingTiers = () => {
  return (
    <section className="pb-20 relative">
      <div className="max-w-7xl mx-auto px-4">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          {PRICING_CONFIG.tiers.map((tier) => (
            <PricingCard key={tier.id} tier={tier} />
          ))}
        </div>
      </div>
    </section>
  );
};
