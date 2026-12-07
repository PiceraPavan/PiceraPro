import { PricingConfig } from "@/types/pricing";

export const PRICING_CONFIG: PricingConfig = {
  title: "Transparent Price",
  description:
    "High-quality professional retouching with transparent, flat-rate pricing. No hidden fees, no complexity.",
  tiers: [
    {
      id: "basic",
      name: "Basic",
      price: "$2.50",
      unit: "per photo",
      priceSubtitle: "Photography Post Production Services",
      description: "Everything for standard photo refinement.",
      features: [
        "Light Skin Face Correction (Up to 3 People)",
        "Red Eye Effect Removal",
        "Blemish Removal",
        "Scar, Pimple, Acne removal",
        "Face Skin Smoothening",
        "Teeth Whitening",
        "Color Correction",
        "Image Cropping",
      ],
      notIncludedFeatures: [
        "Headshots Editing",
        "Studio Photos Editing",
        "Body Retouching",
        "Touch Up of the Background",
        "Newborn Photo Editing",
      ],
      cta: {
        text: "Order Now",
        href: "/contact-us?plan=basic",
      },
    },
    {
      id: "standard",
      name: "Standard",
      price: "$6.00",
      unit: "per photo",
      priceSubtitle: "Pro Post Production Photography",
      description: "Comprehensive corrections and beauty retouching.",
      features: [
        "Basic Corrections included",
        "Pro Beauty Correction (Up to 3 People)",
        "Body Correction / Retouching",
        "Weight Reduction",
        "Background Enhancement",
        "Removing Stray Hair",
        "Face Wrinkles Removal",
        "Removing Small Objects",
        "Newborn Photo Editing",
        "Portrait Photo Retouching",
      ],
      highlight: "Most Popular",
      cta: {
        text: "Order Now",
        href: "/contact-us?plan=pro",
      },
      notIncludedFeatures: ["Masking Images"],
    },
    {
      id: "professional",
      name: "Professional",
      price: "$12.00",
      unit: "per photo",
      priceSubtitle: "High End Artistry Services",
      description: "Premium level of precision and detail.",
      features: [
        "Pro Corrections included",
        "High End Beauty Correction (Up to 3 People)",
        "High End Eye Retouching",
        "High End Hair Retouching",
        "High End Background Retouching",
        "HDR Effects/HDR Compositing",
        "Following Client's Style",
        "Jewelry Retouching *",
        "Nude-photos Editing",
      ],
      cta: {
        text: "Order Now",
        href: "/contact-us?plan=highend",
      },
      footerText: "* Jewelry separately provided option",
    },
    {
      id: "premium",
      name: "Premium",
      price: "$12.00",
      unit: "per photo",
      priceSubtitle: "Custom Manipulation & Extra Services",
      description: "Specialized tasks and group editing.",
      features: [
        "Braces Removal *",
        "Basic Correction (Up to 10 People)",
        "Merge Photos *",
        "Remove / Restore Elements",
        "Add or Remove People *",
        "Fixing Chromatic Aberration",
        "Eyeglass Glare Removal *",
        "Clothes Colors Changing *",
        "Body Parts Swapping *",
        "Background Replacement *",
      ],
      cta: {
        text: "Order Now",
        href: "/contact-us?plan=extra",
      },
      footerText: "* Separately provided options",
    },
  ],
};

export const ADDITIONAL_SERVICES = [
  {
    title: "Wedding Photo Editing Services",
    price: "0.25",
    image:
      "https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=2069&auto=format&fit=crop",
  },
  {
    title: "Photo Restoration Services",
    price: "30.00",
    image:
      "https://images.unsplash.com/photo-1511285560929-80b456fea0bc?q=80&w=2070&auto=format&fit=crop",
  },
  {
    title: "Product Photo Editing Services",
    price: "0.99",
    image:
      "https://images.unsplash.com/photo-1542291026-7eec264c27ff?q=80&w=2070&auto=format&fit=crop",
  },
  {
    title: "Jewelry Photo Editing Services",
    price: "6.00",
    image:
      "https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?q=80&w=2070&auto=format&fit=crop",
  },
  {
    title: "Real Estate Photo Editing Services",
    price: "1.50",
    image:
      "https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=1973&auto=format&fit=crop",
  },
];
