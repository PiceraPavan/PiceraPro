import React from "react";
import { PRICING_CONFIG } from "@/config/pricing";

export const PricingHero = () => {
  return (
    <section className="relative pt-40 pb-24 overflow-hidden">
      <div className="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[700px] bg-gradient-to-b from-primary/10 via-primary/5 to-transparent -z-10" />

      {/* Decorative elements */}
      <div className="absolute top-20 left-[10%] w-64 h-64 bg-primary/5 rounded-full blur-3xl -z-10 animate-pulse" />
      <div className="absolute top-40 right-[10%] w-72 h-72 bg-primary/5 rounded-full blur-3xl -z-10 animate-pulse" />

      <div className="max-w-7xl mx-auto px-4 text-center">
        <div className="inline-block px-4 py-1.5 rounded-full bg-primary/10 text-primary text-[10px] font-black tracking-widest uppercase mb-8">
          Transparent Pricing
        </div>
        <h1 className="text-6xl md:text-7xl font-black text-foreground mb-8 tracking-tighter leading-[0.9]">
          {PRICING_CONFIG.title}
        </h1>
        <p className="text-md md:text-xl text-muted-foreground max-w-3xl mx-auto leading-relaxed font-medium">
          {PRICING_CONFIG.description}
        </p>
      </div>
    </section>
  );
};
