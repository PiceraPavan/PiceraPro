"use client";

import { Icon } from "@/components/ui/icons";
import {
  Package01Icon,
  FlashIcon,
  ChampionIcon,
  Shield01Icon,
} from "@hugeicons/core-free-icons";

const FEATURES = [
  {
    title: "Place Order",
    description:
      "Choose your service and specify your retouching requirements in seconds.",
    icon: Package01Icon,
    color: "bg-blue-500/10 text-blue-500",
  },
  {
    title: "Quick Response",
    description:
      "Our team reviews your request instantly to ensure a fast start to your project.",
    icon: FlashIcon,
    color: "bg-amber-500/10 text-amber-500",
  },
  {
    title: "Superior Work",
    description:
      "Expect nothing less than technical mastery and artistic perfection in every edit.",
    icon: ChampionIcon,
    color: "bg-emerald-500/10 text-emerald-500",
  },
  {
    title: "Secure Payment",
    description:
      "Complete your order with peace of mind using our highly secure payment gateways.",
    icon: Shield01Icon,
    color: "bg-purple-500/10 text-purple-500",
  },
];

export function FeaturesSection() {
  return (
    <section className="w-full py-10 md:py-18 bg-background relative overflow-hidden">
      {/* Decorative background elements */}
      <div className="absolute top-0 left-1/4 w-96 h-96 bg-primary/5 rounded-full blur-3xl -z-10" />
      <div className="absolute bottom-0 right-1/4 w-96 h-96 bg-accent/5 rounded-full blur-3xl -z-10" />

      <div className="mx-auto max-w-390 px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-10 md:mb-20">
          <h2 className="text-3xl md:text-5xl font-bold tracking-tight mb-6">
            Streamlined for{" "}
            <span className="text-primary">Professional Excellence</span>
          </h2>
          <p className="text-muted-foreground text-lg max-w-2xl mx-auto">
            Our workflow is designed to save you time while delivering the
            highest quality retouching in the industry.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          {FEATURES.map((feature, index) => (
            <div
              key={index}
              className="group relative p-8 rounded-[2rem] bg-card border border-border shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2"
            >
              <div
                className={`w-14 h-14 rounded-2xl ${feature.color} flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300`}
              >
                <Icon icon={feature.icon} className="w-7 h-7" />
              </div>
              <h3 className="text-xl font-bold mb-4 tracking-tight">
                {feature.title}
              </h3>
              <p className="text-muted-foreground leading-relaxed">
                {feature.description}
              </p>

              {/* Subtle hover indicator */}
              <div className="absolute bottom-6 right-8 opacity-0 group-hover:opacity-100 transition-opacity">
                <div className="w-8 h-1 bg-primary/20 rounded-full" />
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}
