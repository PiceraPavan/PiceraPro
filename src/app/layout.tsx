import { cn } from "@/lib/utils";
import type { Metadata } from "next";
import { Inter, Roboto } from "next/font/google";
import "./globals.css";

const interHeading = Inter({ subsets: ["latin"], variable: "--font-heading" });

const roboto = Roboto({ subsets: ["latin"], variable: "--font-sans" });

import { BASE_SEO } from "@/seo/config";
import Head from "next/head";

export const metadata: Metadata = {
  title: {
    default: BASE_SEO.title,
    template: `%s | ${BASE_SEO.siteName}`,
  },
  icons:[
    {
      rel: 'icon',
      type: 'image/x-icon',
      url: '/favicon.ico',
      media: '(prefers-color-scheme: light)',
    },
    {
      rel: 'icon',
      type: 'image/png',
      url: '/favicon-dark.png',
      media: '(prefers-color-scheme: dark)',
    },
  ],
  description: BASE_SEO.description,
  keywords: BASE_SEO.keywords,
  openGraph: {
    type: "website",
    locale: "en_US",
    url: BASE_SEO.url,
    siteName: BASE_SEO.siteName,
    title: BASE_SEO.title,
    description: BASE_SEO.description,
  },
  twitter: {
    card: "summary_large_image",
    title: BASE_SEO.title,
    description: BASE_SEO.description,
  },
  robots: { index: true, follow: true },
  alternates: { canonical: BASE_SEO.url },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html
      lang="en"
      suppressHydrationWarning
      className={cn(
        "h-full",
        "antialiased",
        "font-sans",
        roboto.variable,
        interHeading.variable,
      )}
    >
      <Head>
        <meta name="apple-mobile-web-app-title" content="PicEra" />
      </Head>
      <body className="min-h-full flex flex-col">
        <main className="flex-1">{children}</main>
      </body>
    </html>
  );
}
