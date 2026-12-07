import React from "react";
import Link from "next/link";
import { FaqContent } from "@/features/info/faq";
import { Icon } from "@/components/ui/icons";
import { ArrowRight01Icon, Mail01Icon } from "@hugeicons/core-free-icons";
import { SITE_CONFIG } from "@/config/site";

import { constructMetadata } from "@/seo/config";
import { Button } from "@/components/ui/button";

export const metadata = constructMetadata({
  title: "Frequently Asked Questions",
  description:
    "Find answers to common questions about our photo retouching services, turnaround times, pricing, and project workflows.",
  keywords: [
    "photo retouching faq",
    "editing turnaround time",
    "picera pro help",
  ],
});

export default function FaqPage() {
  return (
    <main className="min-h-screen bg-background">
      {/* Hero Section */}
      <section className="relative py-24 overflow-hidden">
        <div className="absolute inset-0 bg-primary/[0.02]" />
        <div className="container mx-auto px-4 relative z-10 text-center">
          <h1 className="text-4xl md:text-7xl font-bold tracking-tight mb-6">
            Frequently Asked <span className="text-primary">Questions</span>
          </h1>
          <p className="text-muted-foreground text-xl max-w-2xl mx-auto leading-relaxed">
            Everything you need to know about our photo editing and album design
            services. Can&apos;t find what you&apos;re looking for? Reach out to
            us.
          </p>
        </div>
      </section>

      {/* Main FAQ Content */}
      <section className="py-12 pb-32">
        <FaqContent />
      </section>

      {/* Contact Us CTA */}
      <section className="py-24 border-t border-border/50">
        <div className="container mx-auto px-4">
          <div className="bg-primary/5 rounded-[3rem] p-12 md:p-16 flex flex-col md:flex-row items-center justify-between gap-12 relative overflow-hidden group">
            {/* Decorative background element */}
            <div className="absolute -right-20 -bottom-20 w-80 h-80 bg-primary/10 rounded-full blur-3xl" />

            <div className="relative z-10 max-w-xl text-center md:text-left">
              <div className="size-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mb-6 mx-auto md:mx-0">
                <Icon icon={Mail01Icon} size={28} />
              </div>
              <h2 className="text-3xl md:text-4xl font-bold tracking-tight mb-4">
                Still have questions?
              </h2>
              <p className="text-muted-foreground text-lg leading-relaxed">
                If you couldn&apos;t find the answer to your question in our
                FAQ, please don&apos;t hesitate to contact our support team.
                We&apos;re here to help!
              </p>
            </div>

            <div className="relative z-10 flex-shrink-0">
              <Button asChild className="text-xl  px-4 h-10 ring-0 border-0">
                <Link href={SITE_CONFIG.links.contact}>
                  Get in Touch
                </Link>
              </Button>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
