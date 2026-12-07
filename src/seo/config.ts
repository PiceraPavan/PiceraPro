import type { Metadata } from "next";
import { Service } from "@/types/services";

export const BASE_SEO = {
  title: "PicEra Pro — Premium Photo Retouching",
  description: "Expert photo retouching services trusted by photographers worldwide. Skin smoothing, wedding edits, product photography, photo restoration & more.",
  keywords: ["photo retouching", "photo editing", "skin retouching", "portrait editing", "wedding photography editing", "PicEra Pro"],
  siteName: "PicEra Pro",
  url: "https://www.picerapro.com",
};

interface SEOOptions {
  title?: string;
  description?: string;
  keywords?: string[];
  image?: string;
  url?: string;
}

/**
 * Generate metadata for a page with optional overrides
 */
export function constructMetadata({
  title,
  description,
  keywords = [],
  image,
  url,
}: SEOOptions = {}): Metadata {
  const fullTitle = title 
    ? `${title} | ${BASE_SEO.siteName}` 
    : BASE_SEO.title;

  return {
    title: fullTitle,
    description: description || BASE_SEO.description,
    keywords: [...BASE_SEO.keywords, ...keywords],
    openGraph: {
      title: fullTitle,
      description: description || BASE_SEO.description,
      url: url || BASE_SEO.url,
      siteName: BASE_SEO.siteName,
      images: image ? [{ url: image }] : undefined,
      type: "website",
    },
    twitter: {
      card: "summary_large_image",
      title: fullTitle,
      description: description || BASE_SEO.description,
      images: image ? [image] : undefined,
    },
    alternates: {
      canonical: url || BASE_SEO.url,
    },
  };
}

/**
 * Generate metadata dynamically for a service page
 */
export function generateServiceMetadata(service: Service): Metadata {
  return constructMetadata({
    title: `${service.title} Services`,
    description: service.overview?.content || service.description,
    keywords: [
      service.title.toLowerCase(),
      `${service.title.toLowerCase()} service`,
      `${service.title.toLowerCase()} editing`,
      ...service.showcase.map(s => s.title.toLowerCase()),
    ],
    image: service.image,
    url: `${BASE_SEO.url}${service.href}`,
  });
}
