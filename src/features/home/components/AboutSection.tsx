"use client";

import React from "react";
import { BRAND } from "@/config/nav";

export function AboutSection() {
  return (
    <section className="w-full h-8/12 py-24 md:py-32 bg-background flex items-center">
      <div className="mx-auto max-w-390 px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
          {/* Left Side: Large Heading/Stats */}
          <div className="relative">
            <div className="absolute -top-12 -left-12 w-64 h-64 bg-primary/10 rounded-full blur-3xl" />
            <div className="relative space-y-8">
              <div className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/5 border border-primary/10 text-primary text-sm font-bold uppercase tracking-wider">
                Since 2019
              </div>
              <h2 className="text-4xl md:text-6xl font-bold tracking-tight leading-[1.1]">
                Redefining the Standards of <span className="text-primary">Digital Perfection.</span>
              </h2>
            </div>
          </div>

          {/* Right Side: Rephrased SEO Content */}
          <div className="lg:pl-8 space-y-8">
            <div className="space-y-6 text-lg md:text-xl text-muted-foreground leading-relaxed">
              <p>
                <span className="font-bold text-foreground">{BRAND.name}</span> has been a global leader in 
                <span className="text-foreground"> premium photo retouching</span> since 2019. Our expert team specializes 
                in <span className="text-foreground">high-end image editing</span>, blending creative artistry with technical precision 
                to serve those who demand nothing less than perfection.
              </p>
              <p>
                Whether you require <span className="text-foreground">professional portrait retouching</span>, 
                <span className="text-foreground"> cinematic wedding edits</span>, or 
                <span className="text-foreground"> high-conversion product photography editing</span>, we provide a full spectrum 
                of services crafted to elevate every photograph to its ultimate potential.
              </p>
            </div>
            
            <div className="pt-4">
              <div className="h-1 w-20 bg-primary/30 rounded-full" />
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
