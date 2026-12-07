/**
 * site.ts — General site configuration including contact details
 */

export const SITE_CONFIG = {
  name: "PicEra Pro",
  contact: {
    infoEmail: "info@picerapro.com",
    supportEmail: "info@picerapro.com",
    pateronEmail: "pateron@picerapro.com",
    phone: "+91 931-577-8706",
    address: "PicEra (P) LTD, 575 A First Floor, Chirag Delhi New Delhi, - 110017 IN",
    businessHours: "Mon - Fri, 9:00 AM - 6:00 PM IST",
  },
  links: {
    faq: "/faq",
    contact: "/contact-us",
  },
  url: "https://picerapro.com",
  seo: {
    sitemap: {
      changefreq: "weekly",
      priority: 0.8,
      revalidate: 3600, // Revalidation duration in seconds
    },
  },
} as const;
