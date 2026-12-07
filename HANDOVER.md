# PicEra Pro — Developer Handover Guide

Welcome to the **PicEra Pro** frontend repository! This document outlines the project architecture, developer workflows, and deployment procedures to help you get up to speed quickly.

---

## 1. Project Overview & Architecture
* **Purpose**: A highly optimized static website designed for maximum SEO performance and fast rendering. Its main goal is to showcase PicEra's products and photo-editing services in a premium, visually compelling manner.
* **Tech Stack**:
  * **Framework**: Next.js (configured for static exports)
  * **Language**: TypeScript
  * **Styling**: Tailwind CSS (v4)
  * **Components**: Shadcn UI & Radix UI

### Key Directories
* `/src/app`: Page routing, layouts, and global styles. Uses Next.js App Router.
* `/src/config`: Static configurations (menus, site metadata, services page content) that drive the layout and content.
* `/src/features`: Component implementations and styling split by pages/features (e.g., pricing, services, legal).
* `/src/seo`: SEO-specific helper functions and meta definitions.

---

## 2. Dynamic Configurations & Future CRM Integration
The site's pages and structures are driven by the configuration files in `src/config/`. For example, service pages are dynamically generated at build time using [generateStaticParams](file:///c:/Users/OfficeUser-PC1/Documents/project/picera-pro/src/app/(app)/services/[id]/page.tsx#L12-L16) by reading the keys of the `SERVICES` object in [services.ts](file:///c:/Users/OfficeUser-PC1/Documents/project/picera-pro/src/config/services.ts).

### Current Configuration Management:
* **The Config Source**: Config files like `src/config/services.ts` dictate the visual layout, texts, and content of service sections.
* **Admin Panel Updates**: The structure is designed to let an external admin panel generate and save these configurations dynamically.

### Future Roadmap (CRM Integration):
* **Centralized CRM**: Later down the line, the system is designed to have most site configurations and content managed directly via a central CRM. The frontend can then fetch this structure from the CRM's API during build/deployment, removing the need for manual configuration updates in the repository.

---

## 3. Local Development
To run the project locally, install dependencies and start the Next.js development server:

```bash
# Install dependencies
npm install

# Start the dev server
npm run dev
```

The application will be accessible at [http://localhost:3000](http://localhost:3000).

---

## 4. Deployment Guide
This site is configured for **Static Site Generation (SSG)** to ensure high SEO and page load speeds. Do not use Server-Side Rendering (SSR).

### Step-by-Step Deployment:
1. **Build the Static Assets**:
   Run the build script to compile and generate static HTML/CSS/JS files:
   ```bash
   npm run build
   ```
   This will output a folder named `out` in the root directory.
   
2. **Transfer Assets to Server**:
   * Open **Filezilla** (or your preferred FTP/SFTP client).
   * Connect to the server.
   * Upload all contents inside the `/out` directory to the target public folder on the web host.

---

## 5. Ongoing Status & Known Debt
* **Bugs & Issues**: There are currently no known bugs or outstanding refactoring tasks in this repository.
* **Troubleshooting**: If dynamic routes are not resolving, verify that the service ID exists in [services.ts](file:///c:/Users/OfficeUser-PC1/Documents/project/picera-pro/src/config/services.ts) and is included in the static build parameters.
