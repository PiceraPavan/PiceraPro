"use client";

import { usePathname } from "next/navigation";
import { SERVICES_LIST } from "../../config/services";
import { ServiceItem } from "./ServiceItem";
import { cn } from "@/lib/utils";

interface MegaMenuProps {
  onItemClick?: () => void;
  className?: string;
}

export function MegaMenu({ onItemClick, className }: MegaMenuProps) {
  const pathname = usePathname();
  
  return (
    <div
      className={cn(
        "w-full  rounded-2xl border border-border bg-card/95 p-4 shadow-2xl backdrop-blur-xl animate-in fade-in slide-in-from-top-4 duration-300",
        className,
      )}
    >
      <div className="grid grid-cols-1 gap-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        {SERVICES_LIST.map((service) => (
          <ServiceItem
            key={service.href}
            service={service}
            onClick={onItemClick}
            isActive={pathname === service.href}
          />
        ))}
      </div>
    </div>
  );
}
