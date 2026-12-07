export interface PricingTier {
  id: string;
  name: string;
  price: string;
  unit: string;
  description: string;
  features: string[];
  notIncludedFeatures?: string[];
  cta: {
    text: string;
    href: string;
  };
  highlight?: string;
  footerText?: string;
  priceSubtitle?: string;
}

export interface PricingConfig {
  title: string;
  description: string;
  tiers: PricingTier[];
}
