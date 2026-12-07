import React from "react";
import { Icon } from "@/components/ui/icons";
import { 
  CloudUploadIcon, 
  MagicWand01Icon,
  PackageCheck,  
} from "@hugeicons/core-free-icons";

const steps = [
  {
    icon: CloudUploadIcon,
    title: "1. Upload Your Photos",
    description: "Upload your raw or high-res images through our secure portal. Tell us your requirements."
  },
  {
    icon: MagicWand01Icon,
    title: "2. Expert Retouching",
    description: "Our specialist editors work their magic, following your specific style and brand guidelines."
  },
  {
    icon: PackageCheck,
    title: "3. Review & Approve",
    description: "Download your perfectly edited photos. We offer unlimited revisions until you are 100% satisfied."
  }
];

export const PricingProcess = () => {
  return (
    <section className="py-24 bg-white">
      <div className="max-w-7xl mx-auto px-4">
        <div className="text-center mb-16">
          <h2 className="text-4xl md:text-5xl font-black mb-6 tracking-tight">Our Simple Process</h2>
          <p className="text-muted-foreground text-lg max-w-2xl mx-auto font-medium">
            Getting professional results is easier than you think. Three simple steps to perfection.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-12">
          {steps.map((step, index) => (
            <div key={index} className="flex flex-col items-center text-center group">
              <div className="w-20 h-20 rounded-[2rem] bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary/10 transition-colors duration-500">
                <Icon icon={step.icon} className="w-8 h-8 text-primary" strokeWidth={2} />
              </div>
              <h3 className="text-2xl font-black mb-4 tracking-tight">{step.title}</h3>
              <p className="text-muted-foreground leading-relaxed">
                {step.description}
              </p>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};
