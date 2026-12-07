import React from "react";
import { SITE_CONFIG } from "@/config/site";
import { Icon } from "@/components/ui/icons";
import { Mail01Icon, CallIcon, Location01Icon, Time01Icon } from "@hugeicons/core-free-icons";

export function ContactInfo() {
  const contactDetails = [
    {
      icon: Mail01Icon,
      label: "Email",
      value: SITE_CONFIG.contact.infoEmail,
      href: `mailto:${SITE_CONFIG.contact.infoEmail}`,
    },
    {
      icon: CallIcon,
      label: "Phone",
      value: SITE_CONFIG.contact.phone,
      href: `tel:${SITE_CONFIG.contact.phone}`,
    },
    {
      icon: Location01Icon,
      label: "Our Studio",
      value: SITE_CONFIG.contact.address,
      href: "#", // Add google maps link if available
    },
    {
      icon: Time01Icon,
      label: "Support Hours",
      value: SITE_CONFIG.contact.businessHours,
    },
  ];

  return (
    <div className="space-y-12">
      <div className="space-y-6">
        <h2 className="text-3xl font-bold tracking-tight text-foreground">
          Contact <span className="text-primary">Information</span>
        </h2>
        <p className="text-muted-foreground text-lg leading-relaxed max-w-md">
          Have a specific inquiry or just want to say hi? We&apos;d love to hear
          from you. Our team typically responds within 24 hours.
        </p>
      </div>

      <div className="grid gap-8">
        {contactDetails.map((item, idx) => (
          <div key={idx} className="flex items-start gap-6 group">
            <div className="flex-shrink-0 size-14 rounded-2xl bg-primary/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-300">
              <Icon icon={item.icon} size={24} strokeWidth={2} />
            </div>
            <div className="space-y-1">
              <p className="text-sm font-bold tracking-widest uppercase text-muted-foreground/60">
                {item.label}
              </p>
              {item.href ? (
                <a
                  href={item.href}
                  className="text-xl font-semibold text-foreground hover:text-primary transition-colors block leading-snug"
                >
                  {item.value.split(",").map((line, i) => (
                    <React.Fragment key={i}>
                      {line.trim()}
                      {i < item.value.split(",").length - 1 && <br />}
                    </React.Fragment>
                  ))}
                </a>
              ) : (
                <p className="text-xl font-semibold text-foreground leading-snug">
                  {item.value.split(",").map((line, i) => (
                    <React.Fragment key={i}>
                      {line.trim()}
                      {i < item.value.split(",").length - 1 && <br />}
                    </React.Fragment>
                  ))}
                </p>
              )}
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}
