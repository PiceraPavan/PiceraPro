"use client";

import React from "react";
import { cn } from "@/lib/utils";

interface PaginationProps {
  total: number;
  current: number;
  onChange: (index: number) => void;
}

export const Pagination: React.FC<PaginationProps> = ({ total, current, onChange }) => {
  return (
    <div className="absolute bottom-8 left-1/2 -translate-x-1/2 z-40 flex items-center gap-3">
      {Array.from({ length: total }).map((_, idx) => (
        <button
          key={idx}
          onClick={() => onChange(idx)}
          className={cn(
            "h-1.5 rounded-full transition-all duration-500",
            current === idx
              ? "bg-white w-10 shadow-[0_0_15px_rgba(255,255,255,0.5)]"
              : "bg-white/20 hover:bg-white/40 w-3",
          )}
          aria-label={`Go to slide ${idx + 1}`}
        />
      ))}
    </div>
  );
};
