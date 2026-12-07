import React from "react";
import { SupportHero } from "@/features/info/support/components/SupportHero";
import { SupportFaqPreview } from "@/features/info/support/components/SupportFaqPreview";
import { ContactForm } from "@/features/info/contact-us/components/ContactForm";
import { Icon } from "@/components/ui/icons";
import { Mail01Icon, CallIcon, Clock01Icon } from "@hugeicons/core-free-icons";
import { SITE_CONFIG } from "@/config/site";

import { constructMetadata } from "@/seo/config";

export const metadata = constructMetadata({
  title: "Support Center",
  description: "Get the help you need with PicEra Pro. Browse our support documentation, contact our technical team, or check your project status.",
  keywords: ["picera pro support", "help center", "customer service"],
});

export default function SupportPage() {
  const supportChannels = [
    {
      icon: Mail01Icon,
      title: "Email Support",
      description: "Send us a ticket anytime.",
      value: SITE_CONFIG.contact.supportEmail,
      href: `mailto:${SITE_CONFIG.contact.supportEmail}`,
    },
    {
      icon: CallIcon,
      title: "Phone Support",
      description: "Available during business hours.",
      value: SITE_CONFIG.contact.phone,
      href: `tel:${SITE_CONFIG.contact.phone}`,
    },
    {
      icon: Clock01Icon,
      title: "Business Hours",
      description: SITE_CONFIG.contact.businessHours,
      value: "Response time: < 24h",
    },
  ];

  return (
    <main className="min-h-screen bg-background pb-32">
      <SupportHero />

      {/* Support Channels Grid */}
      <section className="py-20 -mt-12 relative z-20">
        <div className="container mx-auto px-4">
          <div className="grid md:grid-cols-3 gap-6">
            {supportChannels.map((channel, idx) => (
              <div
                key={idx}
                className="bg-card border border-border/50 p-8 rounded-3xl shadow-lg shadow-primary/5 hover:border-primary/20 transition-all group"
              >
                <div className="size-12 rounded-2xl bg-primary/5 flex items-center justify-center text-primary mb-6 group-hover:scale-110 transition-transform">
                  <Icon icon={channel.icon} size={24} />
                </div>
                <h3 className="text-xl font-bold mb-2">{channel.title}</h3>
                <p className="text-muted-foreground text-sm mb-4">
                  {channel.description}
                </p>
                {channel.href ? (
                  <a
                    href={channel.href}
                    className="text-primary font-bold hover:underline"
                  >
                    {channel.value}
                  </a>
                ) : (
                  <p className="text-foreground font-bold">{channel.value}</p>
                )}
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ Preview Section */}
      <section className="py-20">
        <div className="container mx-auto px-4">
          <SupportFaqPreview />
        </div>
      </section>

      {/* Support Form Section */}
      <section className="py-20 border-t border-border/50 mt-20">
        <div className="container mx-auto px-4">
          <div className="grid lg:grid-cols-2 gap-20 items-center">
            <div className="space-y-8">
              <h2 className="text-3xl md:text-5xl font-bold tracking-tight">
                Can&apos;t find what you&apos;re <br />
                <span className="text-primary">looking for?</span>
              </h2>
              <p className="text-muted-foreground text-lg leading-relaxed max-w-lg">
                Fill out the form and our support specialists will get back to
                you as soon as possible. Please provide as much detail as
                possible so we can help you better.
              </p>

              <div className="p-8 rounded-3xl bg-secondary/30 border border-border/50">
                <p className="text-sm font-bold text-primary uppercase tracking-widest mb-2">
                  Pro Tip
                </p>
                <p className="text-muted-foreground">
                  Including your order number or a link to your project can help
                  us resolve your issue significantly faster.
                </p>
              </div>
            </div>

            <div className="relative">
              <div className="absolute -inset-4 bg-primary/5 rounded-[3rem] blur-2xl pointer-events-none" />
              <ContactForm />
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
