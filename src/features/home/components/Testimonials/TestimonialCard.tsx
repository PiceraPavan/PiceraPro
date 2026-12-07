import Image from "next/image";
import { type Testimonial } from "../../config/testimonials";
import { cn } from "@/lib/utils";

interface AuthorInfoProps {
  author: Testimonial["author"];
}

const AuthorInfo = ({ author }: AuthorInfoProps) => (
  <div className="flex items-center gap-3 mt-6">
    <div className="relative size-10 overflow-hidden rounded-full bg-muted border border-border shadow-sm">
      <Image
        src={author.avatar}
        alt={author.name}
        fill
        className="object-cover"
        sizes="40px"
      />
    </div>
    <div className="flex flex-col">
      <h4 className="text-sm font-bold text-foreground leading-none tracking-tight">
        {author.name}
      </h4>
    </div>
  </div>
);

interface TestimonialCardProps {
  testimonial: Testimonial;
  featured?: boolean;
}

export function TestimonialCard({
  testimonial,
  featured,
}: TestimonialCardProps) {
  const { quote, author } = testimonial;

  return (
    <div
      className={cn(
        "break-inside-avoid mb-6 group",
        featured ? "lg:col-span-1" : "",
      )}
    >
      <div
        className={cn(
          "relative p-8 rounded-3xl bg-card border border-border/50 shadow-sm transition-all duration-300 hover:shadow-md",
          featured ? "p-10" : "",
        )}
      >
        <div className="relative">
          <p
            className={cn(
              "text-[15px] leading-relaxed text-foreground/80 font-medium",
              featured
                ? "text-lg md:text-xl font-bold text-foreground leading-tight"
                : "",
            )}
          >
            &quot;{quote}&quot;
          </p>
        </div>

        <AuthorInfo author={author} />
      </div>
    </div>
  );
}
