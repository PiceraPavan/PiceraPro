"use client";

import React from "react";
import { Icon } from "@/components/ui/icons";
import { ChevronLeft, ChevronRight } from "@hugeicons/core-free-icons";

interface ControlsProps {
  onNext: () => void;
  onPrev: () => void;
}

export const Controls: React.FC<ControlsProps> = ({ onNext, onPrev }) => {
  return (
    <>
      <button
        onClick={onPrev}
        className="absolute left-6 md:left-12 top-1/2 -translate-y-1/2 w-8 h-8 md:w-10 md:h-10 rounded-full bg-black/40 hover:bg-black/50 backdrop-blur-md border border-white/10 flex items-center justify-center text-white transition-all z-40"
        aria-label="Previous slide"
      >
        <Icon icon={ChevronLeft} className="w-4 h-4 md:w-8 md:h-8" />
      </button>
      <button
        onClick={onNext}
        className="absolute right-6 md:right-12 top-1/2 -translate-y-1/2 w-8 h-8 md:w-10 md:h-10 rounded-full bg-black/40 hover:bg-black/50 backdrop-blur-md border border-white/10 flex items-center justify-center text-white transition-all z-40"
        aria-label="Next slide"
      >
        <Icon icon={ChevronRight} className="w-4 h-4 md:w-8 md:h-8" />
      </button>
    </>
  );
};
