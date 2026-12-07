"use client";

import { useState } from "react";
import { cn } from "@/lib/utils";
import { Icon } from "@/components/ui/icons";
import { ArrowDown01Icon, HelpCircleIcon } from "@hugeicons/core-free-icons";
import { FaqItem } from "@/config/faq";

interface FaqAccordionProps {
  items: FaqItem[];
}

export function FaqAccordion({ items }: FaqAccordionProps) {
  const [openId, setOpenId] = useState<string | null>(items[0]?.id || null);

  const toggleItem = (id: string) => {
    setOpenId(openId === id ? null : id);
  };

  return (
    <div className="space-y-4">
      {items.map((item) => {
        const isOpen = openId === item.id;
        
        return (
          <div 
            key={item.id}
            className={cn(
              "group border border-border/50 rounded-3xl transition-all duration-300 bg-card overflow-hidden",
              isOpen ? "shadow-xl shadow-primary/5 border-primary/20 bg-primary/[0.01]" : "hover:border-primary/20 hover:bg-muted/30"
            )}
          >
            <button
              onClick={() => toggleItem(item.id)}
              className="w-full text-left px-8 py-6 flex items-center justify-between gap-4"
            >
              <div className="flex items-center gap-4">
                <div className={cn(
                  "flex-shrink-0 size-8 rounded-full flex items-center justify-center transition-colors",
                  isOpen ? "bg-primary text-white" : "bg-primary/5 text-primary group-hover:bg-primary/10"
                )}>
                  <Icon icon={HelpCircleIcon} size={16} strokeWidth={2.5} />
                </div>
                <h3 className={cn(
                  "text-lg font-bold tracking-tight transition-colors",
                  isOpen ? "text-primary" : "text-foreground"
                )}>
                  {item.question}
                </h3>
              </div>
              <div className={cn(
                "flex-shrink-0 transition-transform duration-300",
                isOpen ? "rotate-180 text-primary" : "text-muted-foreground"
              )}>
                <Icon icon={ArrowDown01Icon} size={24} />
              </div>
            </button>
            
            <div 
              className={cn(
                "grid transition-all duration-300 ease-in-out",
                isOpen ? "grid-rows-[1fr] opacity-100" : "grid-rows-[0fr] opacity-0"
              )}
            >
              <div className="overflow-hidden">
                <div className="px-8 pb-8 pt-0 pl-20">
                  <p className="text-muted-foreground text-lg leading-relaxed border-l-2 border-primary/10 pl-6">
                    {item.answer}
                  </p>
                </div>
              </div>
            </div>
          </div>
        );
      })}
      
      {items.length === 0 && (
        <div className="text-center py-20 bg-muted/20 rounded-[3rem] border border-dashed border-border">
          <p className="text-muted-foreground">No questions found for this category.</p>
        </div>
      )}
    </div>
  );
}
