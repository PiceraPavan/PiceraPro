"use client";

import Image from "next/image";
import Link from "next/link";
import { type ServiceMeta } from "@/types/services";
import { cn } from "@/lib/utils";

interface ServiceItemProps {
  service: ServiceMeta;
  onClick?: () => void;
  isActive?: boolean;
}

export function ServiceItem({ service, onClick, isActive }: ServiceItemProps) {
  return (
    <div className="p-2 border-2 border-primary rounded-md">
      <Link
        href={service.href}
        onClick={onClick}
        className={cn(
          "group relative flex flex-col overflow-hidden rounded-xl border border-border bg-card transition-all duration-300",
          isActive ? "border-white/20 shadow-xl scale-[1.02]" : "hover:border-primary/50 hover:shadow-lg"
        )}
      >
        <div className="relative aspect-16/10 w-full overflow-hidden">
          <Image
            src={service.image}
            alt={service.title}
            fill
            className={cn("object-cover transition-transform duration-500", !isActive && "group-hover:scale-110")}
            sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 25vw"
          />
          <div className={cn("absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent opacity-0 transition-opacity duration-300", !isActive && "group-hover:opacity-100")} />
        </div>
        <div className={cn(
          "flex items-center justify-center p-1.5 text-center transition-colors duration-300",
          isActive ? "bg-primary text-white" : "bg-white group-hover:text-primary"
        )}>
          <span className={cn(
            "text-[13px] font-bold tracking-tight line-clamp-1",
            isActive ? "text-white" : "text-black group-hover:text-primary"
          )}>
            {service.title}
          </span>
        </div>
      </Link>
    </div>
  );
}
