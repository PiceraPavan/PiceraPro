import React from "react";
import { Icon } from "@/components/ui/icons";
import { CustomerService01Icon } from "@hugeicons/core-free-icons";

export function SupportHero() {
  return (
    <section className="relative py-24 overflow-hidden border-b border-border/50">
      {/* Background gradients */}
      <div className="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-primary/[0.03] to-transparent pointer-events-none" />
      <div className="absolute bottom-0 left-0 w-1/3 h-full bg-gradient-to-r from-accent/[0.03] to-transparent pointer-events-none" />
      
      <div className="container mx-auto px-4 relative z-10">
        <div className="max-w-3xl">
          <div className="size-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mb-8 animate-in fade-in zoom-in duration-700">
            <Icon icon={CustomerService01Icon} size={32} />
          </div>
          <h1 className="text-4xl md:text-7xl font-bold tracking-tight mb-6 animate-in fade-in slide-in-from-left-4 duration-700 delay-100">
            How can we <br />
            <span className="text-primary">help you today?</span>
          </h1>
          <p className="text-muted-foreground text-xl leading-relaxed max-w-2xl animate-in fade-in slide-in-from-left-4 duration-700 delay-200">
            Welcome to the Support Center. Whether you&apos;re experiencing a technical issue 
            or have questions about your order, our dedicated team is here to ensure 
            your experience is seamless.
          </p>
        </div>
      </div>
    </section>
  );
}
