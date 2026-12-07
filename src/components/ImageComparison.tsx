"use client";

import React, { useState, useRef, useEffect } from "react";
import Image from "next/image";
import { cn } from "@/lib/utils";

interface ImageComparisonProps {
  beforeImage: string;
  afterImage: string;
  className?: string;
  aspectRatio?: string;
  beforeAlt?: string;
  afterAlt?: string;
}

export function ImageComparison({
  beforeImage,
  afterImage,
  className,
  aspectRatio = "aspect-4/3",
  beforeAlt = "Before retouching",
  afterAlt = "After professional retouching",
}: ImageComparisonProps) {
  const [sliderPosition, setSliderPosition] = useState(50);
  const [isDragging, setIsDragging] = useState(false);
  const containerRef = useRef<HTMLDivElement>(null);

  const handleMove = (clientX: number) => {
    if (!containerRef.current) return;
    const rect = containerRef.current.getBoundingClientRect();
    const x = Math.max(0, Math.min(clientX - rect.left, rect.width));
    const percent = (x / rect.width) * 100;
    setSliderPosition(percent);
  };

  const onMouseMove = (e: React.MouseEvent) => {
    if (isDragging) handleMove(e.clientX);
  };

  const onTouchMove = (e: React.TouchEvent) => {
    if (isDragging) {
      handleMove(e.touches[0].clientX);
      // Prevent scrolling while interacting with the slider
      if (e.cancelable) e.preventDefault();
    }
  };

  useEffect(() => {
    const handleUp = () => setIsDragging(false);
    window.addEventListener("mouseup", handleUp);
    window.addEventListener("touchend", handleUp);
    return () => {
      window.removeEventListener("mouseup", handleUp);
      window.removeEventListener("touchend", handleUp);
    };
  }, []);

  return (
    <div
      ref={containerRef}
      className={cn(
        "relative rounded-3xl overflow-hidden cursor-ew-resize select-none border border-border shadow-2xl touch-none",
        aspectRatio,
        className,
      )}
      onMouseDown={() => setIsDragging(true)}
      onTouchStart={() => setIsDragging(true)}
      onMouseMove={onMouseMove}
      onTouchMove={onTouchMove}
      onDragStart={(e) => e.preventDefault()}
    >
      {/* After Image (Background) */}
      <div className="absolute inset-0 pointer-events-none select-none">
        <Image
          src={afterImage}
          alt={afterAlt}
          fill
          className="object-cover"
          sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
          priority
          draggable={false}
        />
      </div>

      {/* Before Image (Overlay) */}
      <div
        className="absolute inset-0 overflow-hidden z-10 pointer-events-none select-none"
        style={{ clipPath: `inset(0 ${100 - sliderPosition}% 0 0)` }}
      >
        <Image
          src={beforeImage}
          alt={beforeAlt}
          fill
          className="object-cover"
          sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
          priority
          draggable={false}
        />
      </div>

      {/* Slider Handle */}
      <div
        className="absolute inset-y-0 z-20 flex flex-col items-center justify-center pointer-events-none w-0"
        style={{ left: `${sliderPosition}%` }}
      >
        {/* Vertical Line */}
        <div className="absolute inset-y-0 w-1 bg-white/80 shadow-[0_0_10px_rgba(0,0,0,0.3)] left-1/2 -translate-x-1/2" />

        {/* Handle Circle */}
        <div className="relative size-10 rounded-full bg-white shadow-xl flex items-center justify-center border-2 border-primary/20 shrink-0">
          <div className="flex gap-1">
            <div className="w-[2px] h-3 bg-primary/40 rounded-full" />
            <div className="w-[2px] h-3 bg-primary/40 rounded-full" />
          </div>
        </div>
      </div>

      {/* Single Dynamic Label */}
      <div className="absolute bottom-4 left-4 z-20 px-4 py-2 rounded-xl bg-black/60 border border-white/10 text-[10px] font-black text-white uppercase tracking-[0.2em] select-none min-w-[80px] text-center">
        {sliderPosition > 50 ? "Before" : "After"}
      </div>
    </div>
  );
}
