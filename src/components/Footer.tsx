
import Link from "next/link";
import { NAV_LINKS, BRAND } from "@/config/nav";
import { FOOTER_CONFIG } from "@/config/footer";
import { SITE_CONFIG } from "@/config/site";
import { LogoPic } from "@/assets/logo";

export default function Footer() {
  const servicesLink = NAV_LINKS.find((link) => link.label === "Services");

  return (
    <footer className="bg-[#050c1c] text-white pt-20 pb-10 border-t border-white/5">
      <div className="mx-auto max-w-450 px-4 sm:px-6 lg:px-8">
        {/* Main Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 mb-16">
          {/* Brand Column */}
          <div className="space-y-8">
            <Link
              href="/"
              className="inline-block transition-opacity hover:opacity-90"
            >
              <LogoPic />
            </Link>
            <p className="text-white/50 text-[15px] leading-relaxed max-w-xs">
              {BRAND.tagline}. High-end professional retouching services trusted
              by photographers and brands worldwide.
            </p>
            <div className="space-y-4 pt-4 border-t border-white/5">
              <div className="flex flex-col gap-1">
                <span className="text-white/30 text-[10px] font-bold uppercase tracking-widest">
                  Our Studio
                </span>
                <p className="text-white/50 text-sm leading-relaxed whitespace-pre-line">
                  {SITE_CONFIG.contact.address.replace(/, /g, ",\n")}
                </p>
              </div>
              <div className="flex flex-col gap-1">
                <span className="text-white/30 text-[10px] font-bold uppercase tracking-widest">
                  Contact
                </span>
                <a
                  href={`mailto:${SITE_CONFIG.contact.infoEmail}`}
                  className="text-white/50 text-sm hover:text-white transition-colors"
                >
                  {SITE_CONFIG.contact.infoEmail}
                </a>
              </div>
            </div>
          </div>

          {/* Services Column */}
          <div>
            <h3 className="text-white font-bold text-lg mb-8 tracking-tight">
              Services
            </h3>
            <ul className="space-y-4">
              {servicesLink?.children?.map((service) => (
                <li key={service.href}>
                  <Link
                    href={service.href}
                    className="text-white/40 hover:text-white transition-colors duration-200 text-sm font-medium"
                  >
                    {service.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          {/* Configured Sections (Legal, etc.) */}
          {FOOTER_CONFIG.sections.map((section) => (
            <div key={section.title}>
              <h3 className="text-white font-bold text-lg mb-8 tracking-tight">
                {section.title}
              </h3>
              <ul className="space-y-4">
                {section.links.map((link) => (
                  <li key={link.href}>
                    <Link
                      href={link.href}
                      className="text-white/40 hover:text-white transition-colors duration-200 text-sm font-medium"
                    >
                      {link.label}
                    </Link>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>

        {/* Bottom Bar */}
        <div className="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
          <p className="text-white/30 text-[13px] font-medium">
            {FOOTER_CONFIG.copyright}
          </p>
        </div>
      </div>
    </footer>
  );
}
