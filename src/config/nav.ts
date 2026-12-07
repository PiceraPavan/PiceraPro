/**
 * nav.ts — Central navigation configuration
 *
 * HOW TO ADD / REMOVE a nav link:
 *    Just add or remove an entry from NAV_LINKS below. Done.
 *
 * How TO ADD a dropdown:
 *    Add a `children` array to any link object.
 */

import { SERVICES_LIST } from "./services";

export interface NavChild {
  label: string;
  href: string;
  description?: string; /** shown in mega-menu / dropdown */
}

export interface NavLink {
  label: string;
  href: string;
  /** Optional dropdown children */
  children?: NavChild[];
}

export const NAV_LINKS: NavLink[] = [
  { label: "Home",    href: "/" },
  {
    label: "Services",
    href: "/services",
    children: SERVICES_LIST.map(service => ({
      label: service.title,
      href: service.href,
      description: service.description
    })),
  },
  { label: "Pricing",    href: "/pricing" },
  { label: "Gallery",   href: "/gallery" },
  // { label: "About Us",  href: "/about-us" },
  { label: "Contact",   href: "/contact-us" },
];

/** CTA button in the navbar */
export const NAV_CTA = {
  label: "Get a Quote",
  href:  "/contact-us",
} as const;
export const NAV_FREE={
  label:"Try for free",
  href: "/contact-us"
}
/** Brand identity */
export const BRAND = {
  name:     "PicEra Pro",
  tagline:  "Premium Photo Retouching",
} as const;
