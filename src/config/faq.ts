/**
 * faq.ts — FAQ configuration with categories and items
 */

export interface FaqItem {
  id: string;
  question: string;
  answer: string;
  category: string;
}

export const FAQ_CATEGORIES = [
  "All",
  "General",
  "Services",
  "Pricing",
  "Technical",
] as const;

export type FaqCategory = typeof FAQ_CATEGORIES[number];

export const FAQ_ITEMS: FaqItem[] = [
  {
    id: "1",
    category: "General",
    question: "What is PicEra Pro?",
    answer: "PicEra Pro is a premium photo editing and album design service dedicated to transforming your memories into professional masterpieces with precision and care.",
  },
  {
    id: "2",
    category: "Services",
    question: "What types of editing services do you offer?",
    answer: "We offer a wide range of services including real estate enhancement, wedding photo retouching, historical photo restoration, portrait retouching, and custom album design.",
  },
  {
    id: "3",
    category: "Pricing",
    question: "How much do your services cost?",
    answer: "Our pricing varies depending on the complexity of the project. We offer flexible packages for both individual photos and bulk orders. Please visit our Pricing page for more details.",
  },
  {
    id: "4",
    category: "General",
    question: "How long does a typical project take?",
    answer: "Most individual photo edits are completed within 24-48 hours. Larger projects like wedding albums or extensive restorations typically take 5-7 business days.",
  },
  {
    id: "5",
    category: "Technical",
    question: "What file formats do you accept?",
    answer: "We accept most common image formats including JPEG, PNG, TIFF, and RAW files (DNG, CR2, NEF, etc.). For best results, we recommend uploading high-resolution RAW or JPEG files.",
  },
  {
    id: "6",
    category: "Services",
    question: "Can I request custom edits?",
    answer: "Absolutely! We specialize in custom requests. You can specify your requirements in the contact form or during the order process.",
  },
  {
    id: "7",
    category: "Technical",
    question: "How will I receive my edited photos?",
    answer: "Once completed, your photos will be available for download through a secure, high-speed link sent directly to your email.",
  },
];
