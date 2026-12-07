"use client";

import { cn } from "@/lib/utils";
import { PricingPlan } from "@/types/services";
import { Icon } from "@/components/ui/icons";
import { CheckCheck } from "@hugeicons/core-free-icons";
import { Button } from "@/components/ui/button";

interface PricingSectionProps {
  id?: string;
  title: string;
  description: string;
  plans: PricingPlan[];
}

export function PricingSection({ id = "pricing", title, description, plans }: PricingSectionProps) {
  return (
    <section id={id} className="py-24 bg-muted/30 scroll-mt-24">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="text-center max-w-3xl mx-auto mb-16">
          <h2 className="text-3xl md:text-5xl font-bold tracking-tight mb-6">{title}</h2>
          <p className="text-muted-foreground text-lg whitespace-pre-line">{description}</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-12 gap-8">
          {plans.map((plan, idx) => {
            const isPopular = plan.isPopular;
            
            return (
              <div
                key={idx}
                className={cn(
                  "group relative flex flex-col p-10 rounded-[2rem] transition-all duration-500 bg-card border border-border",
                  isPopular 
                    ? "md:col-span-12 lg:col-span-6 shadow-2xl shadow-black/5 border-foreground/10 ring-1 ring-foreground/5" 
                    : "md:col-span-6 lg:col-span-3 hover:border-foreground/20 hover:shadow-xl"
                )}
              >
                {isPopular && (
                  <div className="absolute -top-4 left-10 px-4 py-1.5 bg-foreground text-background text-[10px] font-bold uppercase tracking-[0.2em] rounded-full shadow-sm">
                    Most Popular
                  </div>
                )}

                <div className="mb-10">
                  <span className="text-xs font-bold uppercase tracking-[0.2em] mb-3 block text-muted-foreground">
                    {plan.name}
                  </span>
                  <div className="flex items-baseline gap-1 mb-4">
                    <span className="text-5xl font-bold tracking-tight text-foreground">{plan.price}</span>
                    <span className="text-muted-foreground text-sm font-medium">/ photo</span>
                  </div>
                  <p className="text-muted-foreground text-sm leading-relaxed whitespace-pre-line">
                    {plan.description}
                  </p>
                </div>

                <div className="space-y-4 mb-12 grow">
                  {plan.features.map((feature, fIdx) => (
                    <div key={fIdx} className="flex items-center gap-3">
                      <div className="size-5 rounded-full bg-muted flex items-center justify-center shrink-0">
                        <Icon icon={CheckCheck} className="size-3 text-foreground/70" />
                      </div>
                      <span className="text-sm font-medium text-foreground/80">{feature}</span>
                    </div>
                  ))}
                </div>

                <Button
                  className={cn(
                    "w-full py-4 rounded-xl font-bold text-xs uppercase tracking-[0.2em] transition-all duration-300",
                    isPopular
                      ? "shadow-lg shadow-black/10"
                      : ""
                  )}
                >
                  Choose {plan.name}
                </Button>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
}
