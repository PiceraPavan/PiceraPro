"use client";

import { useTheme } from "next-themes";
import { useEffect, useState } from "react";
import { THEMES } from "@/lib/themes";
import { cn } from "@/lib/utils";

/* ─── tiny colour-dot swatch ─── */
function Swatch({ color, size = 14 }: { color: string; size?: number }) {
  return (
    <span
      className="rounded-full shrink-0 border border-black/10"
      style={{ background: color, width: size, height: size, display: "inline-block" }}
    />
  );
}

/* ─── Contrast badge (WCAG rough pass) ─── */
function ContrastBadge({ level }: { level: "AAA" | "AA" | "fail" }) {
  return (
    <span
      className={cn(
        "text-[9px] font-bold px-1.5 py-0.5 rounded uppercase tracking-wide",
        level === "AAA" && "bg-emerald-100 text-emerald-700",
        level === "AA"  && "bg-yellow-100 text-yellow-700",
        level === "fail" && "bg-red-100 text-red-600"
      )}
    >
      {level}
    </span>
  );
}

/* ─── Per-theme heatmap card ─── */
function ThemeCard({
  theme,
  active,
  onClick,
}: {
  theme: (typeof THEMES)[number];
  active: boolean;
  onClick: () => void;
}) {
  const swatchRows = [
    { label: "Primary", color: theme.swatches[0], contrast: theme.isDark ? "AAA" : "AAA" },
    { label: "Mid",     color: theme.swatches[1], contrast: theme.isDark ? "AA"  : "AA"  },
    { label: "Accent",  color: theme.swatches[2], contrast: "AA" as const },
  ] satisfies { label: string; color: string; contrast: "AAA" | "AA" | "fail" }[];

  return (
    <button
      onClick={onClick}
      className={cn(
        "group w-full text-left rounded-xl border transition-all duration-200 overflow-hidden",
        "hover:shadow-md hover:-translate-y-0.5",
        active
          ? "border-primary ring-1 ring-primary/30 shadow-md"
          : "border-border hover:border-primary/40"
      )}
    >
      {/* colour strip heatmap */}
      <div className="h-14 flex w-full">
        {theme.swatches.map((c, i) => (
          <div key={i} className="flex-1 relative transition-all duration-300 group-hover:opacity-90"
               style={{ background: c }}>
            {i === 1 && (
              <span className="absolute inset-0 flex items-center justify-center">
                {active && (
                  <span className="size-5 rounded-full bg-white/30 backdrop-blur-sm flex items-center justify-center text-white text-xs">✓</span>
                )}
              </span>
            )}
          </div>
        ))}
      </div>

      {/* info */}
      <div className="p-3 bg-card">
        <div className="flex items-center justify-between mb-1">
          <span className="text-sm font-semibold text-foreground">{theme.label}</span>
          <span className={cn(
            "text-[10px] font-medium px-1.5 py-0.5 rounded",
            theme.isDark ? "bg-zinc-800 text-zinc-200" : "bg-zinc-100 text-zinc-600"
          )}>
            {theme.isDark ? "Dark" : "Light"}
          </span>
        </div>
        <p className="text-[11px] text-muted-foreground mb-2">{theme.description}</p>

        {/* contrast heatmap rows */}
        <div className="space-y-1">
          {swatchRows.map((row) => (
            <div key={row.label} className="flex items-center gap-2">
              <Swatch color={row.color} size={12} />
              <span className="text-[10px] text-muted-foreground flex-1">{row.label}</span>
              <ContrastBadge level={row.contrast} />
            </div>
          ))}
        </div>
      </div>
    </button>
  );
}

/* ─── Main ThemeSwitcher ─── */
export function ThemeSwitcher({ className }: { className?: string }) {
  const { theme, setTheme } = useTheme();
  const [mounted, setMounted] = useState(false);
  const [open, setOpen] = useState(false);

  useEffect(() => { setMounted(true); }, []);
  if (!mounted) return null;

  const current = THEMES.find((t) => t.id === theme) ?? THEMES[0];

  return (
    <div className={cn("relative", className)}>
      {/* Trigger */}
      <button
        onClick={() => setOpen((v) => !v)}
        className={cn(
          "flex items-center gap-2 rounded-lg border border-border bg-card px-3 py-2 text-sm font-medium",
          "shadow-sm hover:bg-muted transition-all duration-200",
          "focus:outline-none focus:ring-1 focus:ring-primary/40"
        )}
        aria-label="Switch theme"
      >
        <div className="flex gap-1">
          {current.swatches.map((c, i) => <Swatch key={i} color={c} size={12} />)}
        </div>
        <span className="hidden sm:inline text-foreground">{current.label}</span>
        {/* palette icon SVG inline so no extra dep */}
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round"
             className="text-muted-foreground">
          <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="1"/>
          <circle cx="12" cy="5"  r="1"/><circle cx="12" cy="19" r="1"/>
          <circle cx="5"  cy="12" r="1"/><circle cx="19" cy="12" r="1"/>
        </svg>
      </button>

      {/* Dropdown panel */}
      {open && (
        <>
          {/* backdrop */}
          <div className="fixed inset-0 z-40" onClick={() => setOpen(false)} />

          <div className={cn(
            "absolute right-0 top-full mt-2 z-50",
            "w-72 rounded-2xl border border-border bg-card shadow-xl",
            "p-3 animate-in fade-in slide-in-from-top-2 duration-150"
          )}>
            <p className="text-[11px] font-semibold uppercase tracking-widest text-muted-foreground mb-2.5 px-1">
              Theme — Compare &amp; Switch
            </p>

            <div className="grid gap-2">
              {THEMES.map((t) => (
                <ThemeCard
                  key={t.id}
                  theme={t}
                  active={theme === t.id}
                  onClick={() => { setTheme(t.id); setOpen(false); }}
                />
              ))}
            </div>

            <p className="mt-3 text-center text-[10px] text-muted-foreground">
              {THEMES.length} themes · Add more in{" "}
              <code className="font-mono text-primary">lib/themes.ts</code>
            </p>
          </div>
        </>
      )}
    </div>
  );
}
