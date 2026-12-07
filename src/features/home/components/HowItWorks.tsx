"use client";

import React from "react";
import { cn } from "@/lib/utils";
import { Download, FileText, RotateCcw, Upload } from "@hugeicons/core-free-icons";
import { Icon } from "@/components/ui/icons";

const STEPS = [
  {
    icon: Upload,
    title: "Upload photos",
    description: "Quick and safe uploading of photos to retouching service",
    color: "bg-blue-500/10 text-blue-600",
  },
  {
    icon: FileText,
    title: "Write instructions",
    description: "Write instructions about your photo retouching style",
    color: "bg-purple-500/10 text-purple-600",
  },
  {
    icon: Download,
    title: "Get your edited photos",
    description: "Pay for the photo retouching and get your edited photos back",
    color: "bg-green-500/10 text-green-600",
  },
  {
    icon: RotateCcw,
    title: "Submit for revision if needed",
    description: "Accept the retouched photos or request changes",
    color: "bg-orange-500/10 text-orange-600",
  },
];

export function HowItWorks() {
  return (
    <section className="w-full py-24 bg-slate-50/50 dark:bg-slate-900/20">
      <div className="max-w-390 mx-auto px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-16 space-y-4">
          <h2 className="text-3xl md:text-5xl font-bold tracking-tight text-foreground/90 uppercase">
            How Does It Work?
          </h2>
          <p className="max-w-2xl mx-auto text-muted-foreground text-lg">
            It’s very easy to start using our online photo editing service! 
            You can do it in just 4 simple steps:
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
          {/* Connector Line (Desktop) */}
          <div className="hidden lg:block absolute top-1/4 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-primary/20 to-transparent -z-10" />
          
          {STEPS.map((step, index) => (
            <div 
              key={index}
              className="group relative flex flex-col items-center text-center p-6 rounded-2xl bg-background border border-border/50 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300"
            >
              <div className={cn(
                "size-16 rounded-2xl flex items-center justify-center mb-6 transition-transform group-hover:scale-110 duration-300",
                step.color
              )}>
                <Icon icon={step.icon} className="size-8" />
              </div>
              <div className="absolute -top-3 -right-3 size-8 rounded-full bg-primary text-primary-foreground font-bold text-sm flex items-center justify-center shadow-lg">
                {index + 1}
              </div>
              <h3 className="text-xl font-bold mb-3 text-foreground">
                {step.title}
              </h3>
              <p className="text-muted-foreground leading-relaxed">
                {step.description}
              </p>
            </div>
          ))}
        </div>

        <div className="mt-20 p-8 rounded-[2.5rem] bg-primary/5 border border-primary/10 text-center animate-in fade-in slide-in-from-bottom-8 duration-1000">
          <div className="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-16">
            <div className="space-y-4 max-w-xl text-start">
               <ul className="space-y-3">
                <li className="flex items-start gap-3">
                  <div className="mt-1.5 size-2 rounded-full bg-primary" />
                  <span className="text-foreground font-medium">1. Create account and upload your photo/s.</span>
                </li>
                <li className="flex items-start gap-3">
                  <div className="mt-1.5 size-2 rounded-full bg-primary" />
                  <span className="text-foreground font-medium">2. Write detailed instructions, attach sample photos.</span>
                </li>
                <li className="flex items-start gap-3">
                  <div className="mt-1.5 size-2 rounded-full bg-primary" />
                  <span className="text-foreground font-medium">3. Get your edited photos back.</span>
                </li>
                <li className="flex items-start gap-3">
                  <div className="mt-1.5 size-2 rounded-full bg-primary" />
                  <span className="text-foreground font-medium">4. Accept the work or request changes (if necessary).</span>
                </li>
              </ul>
            </div>
            <div className="h-px md:h-24 w-full md:w-px bg-primary/20" />
            <div className="flex-1 text-center md:text-start">
               <p className="text-base font-medium text-foreground italic leading-relaxed">
                &quot;Be sure that our professional photography retouchers will follow your photo editing guidelines to create a digital masterpiece for your clients.&quot;
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
