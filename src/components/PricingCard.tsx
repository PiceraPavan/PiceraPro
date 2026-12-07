import Link from "next/link";
import { cn } from "@/lib/utils";
import { PricingTier } from "@/types/pricing";
import { Icon } from "./ui/icons";
import { CheckmarkBadge01Icon, Tick01Icon, Cancel01Icon } from "@hugeicons/core-free-icons";
import { Button } from "./ui/button";

interface PricingCardProps {
  tier: PricingTier;
}

export default function PricingCard({ tier }: PricingCardProps) {
  return (
    <div
      className={cn(
        "relative flex flex-col bg-white rounded-[2rem] p-8 transition-all duration-300",
        "border border-border/50 hover:shadow-2xl hover:shadow-primary/5",
        tier.highlight && "ring-2 ring-primary shadow-xl shadow-primary/10",
      )}
    >
      {tier.highlight && (
        <div className="absolute -top-3 left-8 px-4 py-1 rounded-full bg-primary text-white text-[10px] font-bold uppercase tracking-wider">
          {tier.highlight}
        </div>
      )}

      {/* Header: Plan Name */}
      <div className="mb-6">
        <h3 className="text-lg font-bold text-foreground">{tier.name}</h3>
      </div>

      {/* Price Section */}
      <div className="mb-2">
        <div className="flex items-baseline gap-1">
          <span className="text-5xl font-bold text-foreground tracking-tight">
            {tier.price}
          </span>
          <span className="text-muted-foreground font-medium text-sm">
            {tier.unit}
          </span>
        </div>
      </div>

      {/* Price Subtitle/Description */}
      <div className="mb-8">
        <p className="text-sm font-medium text-muted-foreground/70">
          {tier.priceSubtitle || "$0 per month if paid annually"}
        </p>
      </div>

      {/* CTA Button */}
      <div className="mb-10">
        <Button
          asChild
          variant="default"
          className={cn(
            "w-full h-12 rounded-xl font-bold text-sm transition-all",
            !tier.highlight &&
              "bg-primary/90 text-background hover:bg-foreground/90 border-transparent ring-0",
          )}
        >
          <Link href={tier.cta.href}>
            {tier.highlight && <Icon icon={CheckmarkBadge01Icon} height={64} width={64} />}
            {tier.cta.text}
          </Link>
        </Button>
      </div>

      {/* Divider & Summary */}
      <div className="mb-6">
        <p className="text-sm font-bold text-foreground mb-4">
          {tier.description || "Everything necessary to get started."}
        </p>
      </div>

      {/* Features List */}
      <ul className="space-y-4 flex-1">
        {tier.features.map((feature, fIndex) => (
          <li key={`feature-${fIndex}`} className="flex items-start gap-3 group/item">
            <div className="mt-0.5 flex items-center justify-center shrink-0 w-5 h-5 rounded-full bg-primary text-white">
              <Icon icon={Tick01Icon} className="w-3 h-3" strokeWidth={3} />
            </div>
            <span className="text-muted-foreground text-[13px] font-medium leading-tight">
              {feature}
            </span>
          </li>
        ))}
        {tier.notIncludedFeatures?.map((feature, fIndex) => (
          <li key={`not-included-${fIndex}`} className="flex items-start gap-3 group/item opacity-60">
            <div className="mt-0.5 flex items-center justify-center shrink-0 w-5 h-5 rounded-full bg-muted-foreground/20 text-muted-foreground">
              <Icon icon={Cancel01Icon} className="w-3 h-3" strokeWidth={3} />
            </div>
            <span className="text-muted-foreground line-through text-[13px] font-medium leading-tight">
              {feature}
            </span>
          </li>
        ))}
      </ul>

      {tier.footerText && (
        <p className="mt-8 pt-6 border-t border-border/50 text-[11px] font-bold text-muted-foreground/60 uppercase tracking-tight">
          {tier.footerText}
        </p>
      )}
    </div>
  );
}
