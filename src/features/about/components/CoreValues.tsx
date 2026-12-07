import React from "react";
import { Icon } from "@/components/ui/icons";
import {
  SparklesIcon,
  ChampionIcon,
  Trophy,
  Workflow,
  ArrowUpRight01Icon,
  BrushFreeIcons,
} from "@hugeicons/core-free-icons";
import { cn } from "@/lib/utils";

const values = [
  {
    title: `${new Date().getFullYear() - 2018}+ Years Mastery`,
    description:
      "We don't just edit; we craft. Our team brings over a decade and a half of industry-leading expertise to every single frame.",
    icon: Trophy,
    className: "lg:col-span-2",
    color: "text-blue-500",
    bg: "bg-blue-500/10",
  },
  {
    title: "Uncompromising Quality",
    description:
      '"Perfect" is our baseline. We deliver exactly what the customer envisions.',
    icon: ChampionIcon,
    className: "lg:col-span-1",
    color: "text-purple-500",
    bg: "bg-purple-500/10",
  },
  {
    title: "Value-Driven Excellence",
    description:
      "Premium results at a value that makes sense for your business. Perfect results at the right price.",
    icon: SparklesIcon,
    className: "lg:col-span-1",
    color: "text-orange-500",
    bg: "bg-orange-500/10",
  },
  {
    title: "Resilient Innovation",
    description:
      "Born in adversity, we thrive on solving the most complex visual challenges using cutting-edge post-processing technology.",
    icon: Workflow,
    className: "lg:col-span-2",
    color: "text-emerald-500",
    bg: "bg-emerald-500/10",
  },
  {
    title: "Bold Customization",
    description:
      "Every client gets a tailored workflow that captures their unique brand voice and style requirements.",
    icon: BrushFreeIcons,
    className: "lg:col-span-2",
    color: "text-pink-500",
    bg: "bg-pink-500/10",
  },
  {
    title: "Optimistic Scale",
    description: "No project is too large. We grow with our clients.",
    icon: ArrowUpRight01Icon,
    className: "lg:col-span-1",
    color: "text-cyan-500",
    bg: "bg-cyan-500/10",
  },
];

export const CoreValues = () => {
  return (
    <section className="py-24">
      <div className="container px-4 mx-auto">
        <div className="max-w-4xl mb-16">
          <h2 className="text-4xl font-black mb-6 tracking-tight">
            Our values
          </h2>
          <p className="text-lg text-muted-foreground leading-relaxed">
            PicEra Pro is built on a foundation of technical mastery and a
            relentless pursuit of visual perfection.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {values.map((value, index) => (
            <div
              key={index}
              className={cn(
                "p-8 rounded-[2rem] border border-border bg-card/50 backdrop-blur-sm hover:shadow-xl hover:shadow-primary/5 transition-all duration-500 group flex flex-col justify-between",
                value.className,
              )}
            >
              <div>
                <div
                  className={cn(
                    "w-12 h-12 rounded-2xl flex items-center justify-center mb-6 transition-transform duration-500 group-hover:scale-110",
                    value.bg,
                  )}
                >
                  <Icon
                    icon={value.icon}
                    className={cn("w-6 h-6", value.color)}
                    strokeWidth={2}
                  />
                </div>
                <h3 className="text-xl font-black mb-4 tracking-tight">
                  {value.title}
                </h3>
                <p className="text-muted-foreground leading-relaxed text-balance">
                  {value.description}
                </p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};
