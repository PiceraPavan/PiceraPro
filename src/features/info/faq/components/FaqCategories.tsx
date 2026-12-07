"use client";

import { cn } from "@/lib/utils";
import { FAQ_CATEGORIES, FaqCategory } from "@/config/faq";

interface FaqCategoriesProps {
  activeCategory: FaqCategory;
  onCategoryChange: (category: FaqCategory) => void;
}

export function FaqCategories({ activeCategory, onCategoryChange }: FaqCategoriesProps) {
  return (
    <div className="flex flex-wrap lg:flex-col gap-3">
      {FAQ_CATEGORIES.map((category) => {
        const isActive = activeCategory === category;
        
        return (
          <button
            key={category}
            onClick={() => onCategoryChange(category)}
            className={cn(
              "px-6 py-4 rounded-2xl text-sm font-bold tracking-wide uppercase transition-all text-left",
              isActive 
                ? "bg-primary text-white shadow-lg shadow-primary/20 scale-105" 
                : "bg-card border border-border/50 text-muted-foreground hover:border-primary/30 hover:text-primary"
            )}
          >
            {category}
          </button>
        );
      })}
    </div>
  );
}
