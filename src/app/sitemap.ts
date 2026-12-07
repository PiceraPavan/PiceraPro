import { MetadataRoute } from "next";
import { SITE_CONFIG } from "@/config/site";
export const dynamic = "force-static";
import fs from "fs";
import path from "path";

/**
 * Recursively finds all public routes in the src/app directory.
 */
function getRoutes(dir: string, baseRoute = ""): string[] {
  const routes: string[] = [];
  const files = fs.readdirSync(dir, { withFileTypes: true });

  for (const file of files) {
    if (file.isDirectory()) {
      const folderName = file.name;
      
      // Ignore API routes, internal folders, and private folders
      if (folderName === "api" || folderName.startsWith("_") || folderName === "themes") {
        continue;
      }

      // Handle route groups (e.g., (app), (info))
      const isRouteGroup = folderName.startsWith("(") && folderName.endsWith(")");
      const nextBaseRoute = isRouteGroup ? baseRoute : `${baseRoute}/${folderName}`;
      
      const subDir = path.join(dir, folderName);
      
      // Check if this folder has a page.tsx
      if (fs.existsSync(path.join(subDir, "page.tsx"))) {
        routes.push(nextBaseRoute || "/");
      }

      // Recurse into subdirectories
      routes.push(...getRoutes(subDir, nextBaseRoute));
    }
  }

  return Array.from(new Set(routes)); // Remove duplicates
}

export default function sitemap(): MetadataRoute.Sitemap {
  const appDir = path.join(process.cwd(), "src/app");
  
  // Discover routes automatically
  const discoveredRoutes = getRoutes(appDir);
  
  // Filter and map to sitemap format
  return discoveredRoutes
    .filter(route => !route.includes("[")) // Filter out dynamic routes for now unless handled specifically
    .map((route) => ({
      url: `${SITE_CONFIG.url}${route === "/" ? "" : route}`,
      lastModified: new Date(),
      changeFrequency: SITE_CONFIG.seo.sitemap.changefreq,
      priority: route === "/" ? 1 : SITE_CONFIG.seo.sitemap.priority,
    }));
}

// export const revalidate = SITE_CONFIG.seo.sitemap.revalidate;
