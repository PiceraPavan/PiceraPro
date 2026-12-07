import { PRIVACY_CONTENT } from "@/config/legal";
import Link from "next/link";

export default function PrivacyPage() {
  return (
    <>
      {/* Header */}
      <div className="mb-16">
        <h1 className="text-4xl md:text-5xl font-bold tracking-tight text-foreground mb-4">
          {PRIVACY_CONTENT.title}
        </h1>
        <p className="text-muted-foreground font-medium">
          Last Updated: {PRIVACY_CONTENT.lastUpdated}
        </p>
      </div>

      {/* Introduction */}
      <div className="prose prose-lg dark:prose-invert max-w-none mb-12">
        <p className="text-xl text-muted-foreground leading-relaxed italic">
          &quot;{PRIVACY_CONTENT.introduction}&quot;
        </p>
      </div>

      {/* Sections */}
      <div className="space-y-12">
        {PRIVACY_CONTENT.sections.map((section) => (
          <section key={section.id} id={section.id} className="scroll-mt-32">
            <h2 className="text-2xl font-bold text-foreground mb-4 tracking-tight">
              {section.title}
            </h2>
            <p className="text-muted-foreground leading-relaxed text-lg">
              {section.content}
            </p>
          </section>
        ))}
      </div>

      {/* Footer Note */}
      <div className="mt-20 pt-12 border-t border-border">
        <p className="text-muted-foreground">
          Concerned about your data? <Link href="/contact" className="text-primary font-bold hover:underline">Learn more about our security</Link>.
        </p>
      </div>
    </>
  );
}
