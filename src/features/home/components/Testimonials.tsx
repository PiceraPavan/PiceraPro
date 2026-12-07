"use client";

import React from "react";
import { TestimonialHeader } from "./Testimonials/TestimonialHeader";
import { TestimonialGrid } from "./Testimonials/TestimonialGrid";

export function TestimonialsSection() {
  return (
    <section id="testimonials" className="w-full py-12 md:py-16 bg-background/50">
      <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <TestimonialHeader />
        <TestimonialGrid />
      </div>
    </section>
  );
}
