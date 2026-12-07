export interface ServiceMeta {
  id: string;
  title: string;
  href: string;
  description: string;
  image: string;
}

export interface Service extends ServiceMeta, ServicesPageConfig {}

export interface ServiceShowcaseItem {
  id?: string;
  title: string;
  price: string;
  description: string;
  includes: string[];
  before: string;
  after: string;
  isReversed?: boolean;
  hideViewMore?: boolean;
}

export interface PricingPlan {
  name: string;
  price: string;
  description: string;
  features: string[];
  isPopular?: boolean;
}

export interface HeroSlide {
  image: string;
  title: string;
  description: string;
}

export interface GalleryItem {
  id: string;
  before: string;
  after: string;
  title: string;
  aspectRatio?: string;
}

export interface ServicesPageConfig {
  heroSlides: HeroSlide[];
  overview: {
    title: string;
    content: string;
  };
  showcase: ServiceShowcaseItem[];
  pricing: {
    title: string;
    description: string;
    plans: PricingPlan[];
  };
  gallery?: GalleryItem[];
  galleryTitle?: string;
  galleryDescription?: string;
  galleryPrice?: string;
}
