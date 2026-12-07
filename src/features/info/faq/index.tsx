"use client";
import { useState } from "react";
import { FAQ_ITEMS, FAQ_CATEGORIES, FaqCategory } from "@/config/faq";
import { FaqAccordion } from "./components/FaqAccordion";
import { FaqCategories } from "./components/FaqCategories";
import { Icon } from "@/components/ui/icons";
import { Search01Icon } from "@hugeicons/core-free-icons";

export function FaqContent() {
  const [activeCategory, setActiveCategory] = useState<FaqCategory>("All");
  const [searchQuery, setSearchQuery] = useState("");

  const filteredItems = FAQ_ITEMS.filter((item) => {
    const matchesCategory =
      activeCategory === "All" || item.category === activeCategory;
    const matchesSearch =
      item.question.toLowerCase().includes(searchQuery.toLowerCase()) ||
      item.answer.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCategory && matchesSearch;
  });

  return (
    <div className="container mx-auto px-4">
      {/* Search Bar */}
      <div className="max-w-2xl mx-auto mb-20 relative group">
        <div className="absolute left-6 top-1/2 -translate-y-1/2 text-muted-foreground group-focus-within:text-primary transition-colors">
          <Icon icon={Search01Icon} size={24} />
        </div>
        <input
          type="text"
          placeholder="Search for answers..."
          value={searchQuery}
          onChange={(e) => setSearchQuery(e.target.value)}
          className="w-full bg-card border border-border/60 rounded-full py-3 pl-16 pr-8 outline-none focus:border-primary/50 focus:ring-4 focus:ring-primary/5 transition-all text-lg shadow-sm"
        />
      </div>

      <div className="grid lg:grid-cols-[240px_1fr] gap-12 lg:gap-20">
        {/* Categories Sidebar */}
        <aside>
          <div className="sticky top-24">
            <h2 className="text-sm font-bold tracking-widest uppercase text-muted-foreground mb-6 ml-1">
              Categories
            </h2>
            <FaqCategories
              activeCategory={activeCategory}
              onCategoryChange={(cat) => {
                setActiveCategory(cat);
                setSearchQuery(""); // Clear search when category changes for better UX
              }}
            />
          </div>
        </aside>

        {/* FAQ List */}
        <div className="space-y-8">
          <div className="flex items-end justify-between border-b border-border pb-6">
            <h2 className="text-3xl font-bold tracking-tight">
              {activeCategory} <span className="text-primary">Questions</span>
            </h2>
            <p className="text-muted-foreground font-medium">
              Showing {filteredItems.length} results
            </p>
          </div>
          <FaqAccordion items={filteredItems} />
        </div>
      </div>
    </div>
  );
}
