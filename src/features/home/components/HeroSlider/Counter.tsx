"use client";

import React from "react";

interface CounterProps {
  current: number;
  total: number;
}

export const Counter: React.FC<CounterProps> = ({ current, total }) => {
  return (
    <div className="absolute top-8 right-8 z-40 bg-black/40 backdrop-blur-xl px-4 py-1.5 rounded-full text-xs font-semibold text-white border border-white/10 shadow-2xl">
      {current + 1} / {total}
    </div>
  );
};
