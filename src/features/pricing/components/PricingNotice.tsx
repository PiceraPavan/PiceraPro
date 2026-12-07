import React from "react";
import { Icon } from "@/components/ui/icons";
import { 
  InformationCircleIcon, 
  CreditCardIcon, 
  HelpCircleIcon 
} from "@hugeicons/core-free-icons";

export function PricingNotice() {
  return (
    <section className="py-20 bg-background border-border/50">
      <div className="max-w-7xl mx-auto px-4">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
          {/* Instructions Column */}
          <div className="space-y-6">
            <div className="flex items-center gap-3 text-primary">
              <Icon icon={InformationCircleIcon} size={24} strokeWidth={2.5} />
              <h2 className="text-xl font-bold tracking-tight">Instructions & Requirements</h2>
            </div>
            <div className="bg-white/50 backdrop-blur-sm p-6 rounded-3xl border border-border/50 space-y-4">
              <p className="text-muted-foreground leading-relaxed">
                The cost of photo retouching at <span className="text-foreground font-bold">PicEra Pro</span> starts from as low as <span className="text-primary font-bold">$0.25</span> for basic color correction and <span className="text-primary font-bold">$2.50</span> for basic retouching, depending on the complexity of the task and specific requirements.
              </p>
              <p className="text-muted-foreground leading-relaxed">
                <span className="text-foreground font-semibold italic">Important:</span> Please remember to mention all instructions and specific requirements concerning the changes you want us to apply to your photographs when placing your order.
              </p>
              <p className="text-muted-foreground leading-relaxed">
                You are welcome to choose the most suitable option from our specialized retouching packages. We also provide special support for beginning shooters and custom workflow integration for studios.
              </p>
            </div>
          </div>

          {/* Payment & Security Column */}
          <div className="space-y-6">
            <div className="flex items-center gap-3 text-primary">
              <Icon icon={CreditCardIcon} size={24} strokeWidth={2.5} />
              <h2 className="text-xl font-bold tracking-tight">Payment & Security</h2>
            </div>
            <div className="bg-white/50 backdrop-blur-sm p-6 rounded-3xl border border-border/50 space-y-4">
              <p className="text-muted-foreground leading-relaxed">
                Photo retouching prices at <span className="text-foreground font-bold">PicEra Pro</span> have been reasonable and stable, providing professional quality for a competitive price.
              </p>
              <p className="text-muted-foreground leading-relaxed">
                We accept payments in American dollars (USD) and can handle international charges via <span className="text-foreground font-bold">PayPal</span>, credit cards, and other secure global payment gateways.
              </p>
              <div className="flex items-center gap-2 text-xs text-muted-foreground pt-4">
                <Icon icon={HelpCircleIcon} size={14} />
                <span>* PayPal transaction fees may apply depending on your region.</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
