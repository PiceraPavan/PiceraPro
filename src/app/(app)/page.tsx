import Home from "@/features/home";
import { constructMetadata } from "@/seo/config";

export const metadata = constructMetadata({
  title: "Professional Photo Retouching Services",
  description: "Get high-end professional photo retouching starting at $6.99. We specialize in skin smoothing, wedding photo editing, product photography, and historical restoration.",
  keywords: ["photo retouching service", "professional image editing", "high-end retouching"],
});

export default function HomePage() {
  return <Home />;
}