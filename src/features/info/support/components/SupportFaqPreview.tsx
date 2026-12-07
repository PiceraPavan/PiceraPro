import React from "react";
import Link from "next/link";
import { FAQ_ITEMS } from "@/config/faq";
import { FaqAccordion } from "@/features/info/faq/components/FaqAccordion";
import { Icon } from "@/components/ui/icons";
import { ArrowRight01Icon, HelpCircleIcon } from "@hugeicons/core-free-icons";
import { SITE_CONFIG } from "@/config/site";

export function SupportFaqPreview() {
  const generalFaqs = FAQ_ITEMS.filter(item => item.category === "General").slice(0, 4);

  return (
    <div className="space-y-12">
      <div className="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div className="space-y-4">
          <div className="flex items-center gap-3 text-primary font-bold tracking-widest uppercase text-sm">
            <Icon icon={HelpCircleIcon} size={18} />
            Quick Answers
          </div>
          <h2 className="text-3xl font-bold tracking-tight">
            General <span className="text-primary">FAQ</span>
          </h2>
        </div>
        <Link 
          href={SITE_CONFIG.links.faq}
          className="group flex items-center gap-2 text-primary font-bold hover:underline"
        >
          View All FAQs
          <Icon icon={ArrowRight01Icon} size={20} className="group-hover:translate-x-1 transition-transform" />
        </Link>
      </div>

      <div className="max-w-4xl">
        <FaqAccordion items={generalFaqs} />
      </div>
    </div>
  );
}
