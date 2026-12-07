import ServicesPage from "@/features/services";
import { SERVICES } from "@/config/services";
import type { Metadata } from "next";
import { notFound } from "next/navigation";

interface PageProps {
  params: Promise<{ id: string }>;
}

import { generateServiceMetadata } from "@/seo/config";

export async function generateStaticParams() {
  return Object.keys(SERVICES).map((id) => ({
    id: id,
  }));
}

export async function generateMetadata({ params }: PageProps): Promise<Metadata> {
  const { id } = await params;
  const config = SERVICES[id];

  if (!config) {
    return {
      title: "Service Not Found",
    };
  }

  return generateServiceMetadata(config);
}

export default async function Page({ params }: PageProps) {
  const { id } = await params;
  const config = SERVICES[id];

  if (!config) {
    notFound();
  }

  return <ServicesPage config={config} />;
}
