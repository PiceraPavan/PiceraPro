import { Button } from "@/components/ui/button";
import { Icon } from "@/components/ui/icons";
import { ArrowRight01Icon } from "@hugeicons/core-free-icons";
import Link from "next/link";

export const AboutCTA = () => {
  return (
    <section className="py-32 text-center">
      <div className="container px-4 mx-auto">
        <div className="max-w-3xl mx-auto">
          <h2 className="text-5xl font-black mb-8 tracking-tight">
            Experience the Difference
          </h2>
          <p className="text-xl text-muted-foreground mb-10 leading-relaxed">
            Join hundreds of professional photographers and brands who trust
            PicEra Pro for their most critical visual assets.
          </p>
          <div className="flex flex-col sm:flex-row items-center justify-center gap-4 py-2">
            <Button asChild>
              <Link href="/services">
                View Our Services
                <Icon
                  icon={ArrowRight01Icon}
                  className="w-5 h-5 group-hover:translate-x-1 transition-transform"
                />
              </Link>
            </Button>
            <Button asChild variant={"ghost"} className="text-base px-2 py-3">
              <Link href="/contact-us">Get in Touch</Link>
            </Button>
          </div>
        </div>
      </div>
    </section>
  );
};
