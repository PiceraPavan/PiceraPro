import React from "react";

export const PricingCTA = () => {
  return (
    <section className="py-32 bg-muted/30">
      <div className="max-w-6xl mx-auto px-4">
        <div className="p-12 md:p-20 rounded-[3rem] bg-white text-foreground text-center shadow-3xl shadow-foreground/10 relative overflow-hidden group">
          <div className="relative z-10">
            <h2 className="text-4xl md:text-6xl font-black mb-6 tracking-tighter leading-none">
              Not sure which tier you need?
            </h2>
            <p className="text-muted-foreground text-lg md:text-xl mb-12 max-w-2xl mx-auto font-medium">
              Send us a sample image and we&apos;ll provide a free assessment and a custom quote based on your specific requirements.
            </p>
            <div className="flex flex-col sm:flex-row items-center justify-center gap-6">
              <a 
                href="/contact-us" 
                className="w-full sm:w-auto py-5 px-12 rounded-2xl bg-primary text-white font-black text-xs uppercase tracking-widest hover:shadow-2xl hover:shadow-primary/40 hover:-translate-y-1 transition-all"
              >
                Get a Assessment
              </a>
              <a 
                href="/faq" 
                className="w-full sm:w-auto py-5 px-12 rounded-2xl bg-white/10 text-black font-black text-xs uppercase tracking-widest hover:bg-white/20 transition-all border border-black/10"
              >
                View FAQ
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};
