/**
 * footer.ts — Footer-specific configuration
 */

export interface FooterLink {
  label: string;
  href: string;
}

export interface FooterSection {
  title: string;
  links: FooterLink[];
}

export const FOOTER_CONFIG = {
  sections: [
    {
      title: "Info",
      links: [
        { label: "Support Center", href: "/support" },
        { label: "Contact", href: "/contact-us" },
        { label: "About Us", href: "/about-us" },
        { label: "FAQ", href: "/faq" },
      ],
    },
    {
      title: "Legal",
      links: [
        { label: "Privacy Policy", href: "/privacy-policy" },
        { label: "Terms of Service", href: "/terms-of-service" },
      ],
    },
  ],
  socials: [
    { label: "Facebook", href: "https://facebook.com", icon: "facebook" },
    { label: "Instagram", href: "https://instagram.com", icon: "instagram" },
    { label: "Twitter", href: "https://twitter.com", icon: "twitter" },
  ],
  copyright: `©2019 - ${new Date().getFullYear()} PicEra Pro. All rights reserved.`,
} as const;
