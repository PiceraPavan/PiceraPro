import { Icon } from "@/components/ui/icons";
import { Sent02Icon, ShieldCheck, ZapIcon } from "@hugeicons/core-free-icons";

export default function GuarrentedSuccess() {
  const guarantees = [
    {
      icon: <Icon icon={ZapIcon} className="w-6 h-6 text-primary" />,
      title: "Fast Turnaround",
      description:
        "Most projects delivered within 24-48 hours without compromising quality.",
    },
    {
      icon: <Icon icon={ShieldCheck} className="w-6 h-6 text-primary" />,
      title: "Honest Pricing",
      description:
        "No hidden fees. If the work can be done within the tier, we don't charge extra.",
    },
    {
      icon: <Icon icon={Sent02Icon} className="w-6 h-6 text-primary" />,
      title: "Seamless Workflow",
      description:
        "Easy ordering process and dedicated support for all your retouching needs.",
    },
  ];
  return (
    <section className="py-32 bg-muted/30 relative overflow-hidden">
      <div className="max-w-6xl mx-auto px-4 relative z-10">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-16">
          {guarantees.map((item, i) => (
            <div
              key={i}
              className="flex flex-col items-center text-center space-y-6 group"
            >
              <div className="w-20 h-20 rounded-[2.5rem] bg-white shadow-2xl shadow-primary/5 flex items-center justify-center transition-transform duration-500 group-hover:scale-110 group-hover:rotate-3">
                {item.icon}
              </div>
              <div className="space-y-3">
                <h3 className="text-2xl font-black text-foreground tracking-tight">
                  {item.title}
                </h3>
                <p className="text-muted-foreground text-sm leading-relaxed font-medium max-w-[280px]">
                  {item.description}
                </p>
              </div>
            </div>
          ))}
        </div>

        <div className="mt-32 p-12 md:p-20 rounded-[3rem] text-foreground text-center shadow-3xl shadow-foreground/10 relative overflow-hidden group">
          {/* Background Accent */}
          {/* <div className="absolute top-0 right-0 w-64 h-64 bg-primary/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 group-hover:scale-125 transition-transform duration-700" />
            <div className="absolute bottom-0 left-0 w-64 h-64 bg-primary/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2 group-hover:scale-125 transition-transform duration-700" /> */}

          <div className="relative z-10">
            <h2 className="text-4xl md:text-6xl font-black mb-6 tracking-tighter leading-none">
              Not sure which tier you need?
            </h2>
            <p className="text-muted-foreground text-lg md:text-xl mb-12 max-w-2xl mx-auto font-medium">
              Send us a sample image and we&apos;ll provide a free assessment
              and a custom quote based on your specific requirements.
            </p>
            <div className="flex flex-col sm:flex-row items-center justify-center gap-6">
              <a
                href="/contact-us"
                className="w-full sm:w-auto py-5 px-12 rounded-2xl bg-primary text-white font-black text-xs uppercase tracking-widest hover:shadow-2xl hover:shadow-primary/40 hover:-translate-y-1 transition-all"
              >
                Get a Assessment
              </a>
              <a
                href="/faq"
                className="w-full sm:w-auto py-5 px-12 rounded-2xl bg-white/10 text-black font-black text-xs uppercase tracking-widest hover:bg-white/20 transition-all border border-white/10"
              >
                View FAQ
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
