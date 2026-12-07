// ─────────────────────────────────────────────────────────────
//  THEME REGISTRY  — add a new theme in ONE line below ↓
// ─────────────────────────────────────────────────────────────
export const THEMES = [
  {
    id: "picera-pro",
    label: "PicEra Pro",
    description: "Brand default — Violet · Purple · Pink",
    isDark: false,
    swatches: ["oklch(0.54 0.29 293)", "oklch(0.63 0.27 293)", "oklch(0.65 0.23 340)"],
  },
  {
    id: "studio-dark",
    label: "Studio Dark",
    description: "Cinematic luxury dark mode",
    isDark: true,
    swatches: ["oklch(0.115 0.01 270)", "oklch(0.627 0.265 293)", "oklch(0.68 0.22 340)"],
  },
  {
    id: "clean-pro",
    label: "Clean Pro",
    description: "US / EU market — Indigo & Coral",
    isDark: false,
    swatches: ["oklch(0.985 0 0)", "oklch(0.482 0.233 264)", "oklch(0.75 0.18 45)"],
  },
  // 👇 Add new theme here (1 line) + create src/app/themes/<id>.css
] as const;

export type ThemeId = (typeof THEMES)[number]["id"];
export const DEFAULT_THEME: ThemeId = "picera-pro";
export const THEME_IDS: string[] = THEMES.map((t) => t.id);
