import Link from "next/link";
import { ContactForm } from "@/features/info/contact-us/components/ContactForm";
import { ContactInfo } from "@/features/info/contact-us/components/ContactInfo";
import { Icon } from "@/components/ui/icons";
import { ArrowRight01Icon, HelpCircleIcon } from "@hugeicons/core-free-icons";
import { SITE_CONFIG } from "@/config/site";

import { constructMetadata } from "@/seo/config";
import { Button } from "@/components/ui/button";

export const metadata = constructMetadata({
  title: "Contact Us",
  description:
    "Get in touch with PicEra Pro for professional photo retouching inquiries, custom quotes, or technical support. We're here to help you achieve digital perfection.",
  keywords: [
    "contact picera pro",
    "photo retouching support",
    "custom retouching quote",
  ],
});

export default function ContactUsPage() {
  return (
    <main className="min-h-screen bg-background">
      {/* Hero Section */}
      <section className="relative py-24 overflow-hidden">
        <div className="absolute inset-0 bg-primary/[0.02]" />
        <div className="container mx-auto px-4 relative z-10 text-center">
          <h1 className="text-4xl md:text-7xl font-bold tracking-tight mb-6">
            Let&apos;s Start a{" "}
            <span className="text-primary">Conversation</span>
          </h1>
          <p className="text-muted-foreground text-xl max-w-2xl mx-auto leading-relaxed">
            Whether you have a question about our services, pricing, or anything
            else, our team is ready to answer all your questions.
          </p>
        </div>
      </section>

      {/* Main Content */}
      <section className="py-20">
        <div className="container mx-auto px-4">
          <div className="grid lg:grid-cols-2 gap-16 lg:gap-32 items-center">
            {/* Left: Contact Info */}
            <ContactInfo />

            {/* Right: Contact Form */}
            <div className="relative">
              <ContactForm />
            </div>
          </div>
        </div>
      </section>

      {/* FAQ Redirect CTA */}
      <section className="py-24 border-t border-border/50">
        <div className="container mx-auto px-4">
          <div className="bg-secondary/30 rounded-[3rem] p-12 md:p-16 text-center relative overflow-hidden group">
            {/* Decorative background elements */}
            <div className="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full blur-3xl group-hover:bg-primary/10 transition-colors" />
            <div className="absolute bottom-0 left-0 w-48 h-48 bg-accent/5 rounded-full blur-3xl group-hover:bg-accent/10 transition-colors" />

            <div className="relative z-10">
              <div className="size-16 rounded-2xl bg-primary/10 flex items-center justify-center text-primary mx-auto mb-8">
                <Icon icon={HelpCircleIcon} size={32} />
              </div>
              <h2 className="text-3xl md:text-4xl font-bold tracking-tight mb-4">
                Still have questions?
              </h2>
              <p className="text-muted-foreground text-lg mb-10 max-w-xl mx-auto">
                Our comprehensive FAQ center covers everything from project
                timelines to licensing and custom requests.
              </p>
              <Button asChild className="text-xl px-6 py-5">
                <Link
                  href={SITE_CONFIG.links.faq}                >
                  Visit FAQ Center
                  <Icon icon={ArrowRight01Icon} size={24} />
                </Link>
              </Button>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
