import React from "react";
import Image from "next/image";
import { ADDITIONAL_SERVICES } from "@/config/pricing";

export const AdditionalServices = () => {
  return (
    <section className="py-24 bg-muted/30">
      <div className="max-w-7xl mx-auto px-4">
        <div className="text-center mb-16">
          <h2 className="text-4xl md:text-5xl font-black mb-6 tracking-tight">Additional Services</h2>
          <p className="text-muted-foreground text-lg max-w-2xl mx-auto font-medium">
            Specialized retouching services for various niches with dedicated pricing.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {ADDITIONAL_SERVICES.map((service, index) => (
            <div 
              key={index} 
              className="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-border"
            >
              {/* Image Container */}
              <div className="relative aspect-[16/9] overflow-hidden">
                <Image 
                  src={service.image} 
                  alt={service.title}
                  fill
                  className="object-cover transition-transform duration-700"
                  sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
                />
                {/* Price Badge */}
                <div className="absolute bottom-4 right-4 bg-primary text-white px-4 py-2 rounded-lg shadow-lg">
                  <div className="text-[10px] font-black uppercase tracking-wider opacity-70 leading-none mb-1">From</div>
                  <div className="text-lg font-black leading-none">${service.price}</div>
                  <div className="text-[10px] font-bold opacity-70 leading-none mt-0.5">per photo</div>
                </div>
              </div>
              
              {/* Content */}
              <div className="p-6 text-center">
                <h3 className="text-lg font-black text-foreground tracking-tight group-hover:text-primary transition-colors">
                  {service.title}
                </h3>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
};
