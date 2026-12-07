import Footer from "@/components/Footer";
import NavBar from "@/components/NavBar";
import StatsCTA from "@/components/StatsCTA";
import { ThemeProvider } from "@/components/providers/theme-provider";
import type { Metadata } from "next";

export const metadata: Metadata = {
  title: {
    default: "PicEra Pro — Premium Photo Retouching",
    template: "%s | PicEra Pro",
  },
  description:
    "Expert photo retouching services trusted by photographers worldwide. Skin smoothing, wedding edits, product photography, photo restoration & more — starting at $6.99.",
  keywords: [
    "photo retouching",
    "photo editing service",
    "skin retouching",
    "wedding photo editing",
    "product photo editing",
    "photo restoration",
    "portrait editing",
    "PicEra Pro",
  ],
  openGraph: {
    type: "website",
    locale: "en_US",
    url: "https://www.picerapro.com",
    siteName: "PicEra Pro",
    title: "PicEra Pro — Premium Photo Retouching",
    description:
      "Expert photo retouching services trusted by photographers worldwide.",
  },
  twitter: {
    card: "summary_large_image",
    title: "PicEra Pro — Premium Photo Retouching",
    description:
      "Expert photo retouching services trusted by photographers worldwide.",
  },
  robots: { index: true, follow: true },
  alternates: { canonical: "https://www.picerapro.com" },
};

import { ScrollToTop } from "@/components/ScrollToTop";

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <ThemeProvider>
      <NavBar />

      {children}

      <Footer />
      <ScrollToTop />
    </ThemeProvider>
  );
}
