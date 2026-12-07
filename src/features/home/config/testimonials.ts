export interface Testimonial {
  id: number;
  quote: string;
  author: {
    name: string;
    role: string;
    avatar: string;
  };
  /** Whether the author info is at the top or bottom of the quote */
  infoPosition: "top" | "bottom";
}

export const TESTIMONIALS: Testimonial[] = [
  {
    id: 1,
    quote: "PicEra Pro transformed my wedding season. Their cinematic touch and fast turnaround allowed me to deliver galleries to my clients faster than ever without compromising quality.",
    author: {
      name: "Sarah Jenkins",
      role: "Wedding Photographer",
      avatar: "https://i.pravatar.cc/150?u=sarah_jenkins",
    },
    infoPosition: "top",
  },
  {
    id: 2,
    quote: "Our e-commerce sales saw a significant boost after switching to PicEra Pro for our product and jewellery editing. The brilliance they bring to gemstones is unmatched.",
    author: {
      name: "Mark Thompson",
      role: "E-commerce Director",
      avatar: "https://i.pravatar.cc/150?u=mark",
    },
    infoPosition: "bottom",
  },
  {
    id: 3,
    quote: "As a real estate agent, first impressions are everything. Their sky replacements and clutter removal make my listings stand out and sell much faster.",
    author: {
      name: "Elena Rodriguez",
      role: "Real Estate Broker",
      avatar: "https://i.pravatar.cc/150?u=elena",
    },
    infoPosition: "top",
  },
  {
    id: 4,
    quote: "The skin smoothing and body contouring are incredibly natural. They preserve the subject's character while achieving that high-end editorial look I need for my portraits.",
    author: {
      name: "David Chen",
      role: "Portrait Photographer",
      avatar: "https://i.pravatar.cc/150?u=david",
    },
    infoPosition: "bottom",
  },
  {
    id: 5,
    quote: "I sent in a 50-year-old water-damaged photo of my grandparents. I was blown away by the restoration — it looks like it was taken yesterday. Simply magical.",
    author: {
      name: "Linda Harrison",
      role: "Family Historian",
      avatar: "https://i.pravatar.cc/150?u=linda",
    },
    infoPosition: "bottom",
  },
  {
    id: 6,
    quote: "Their attention to detail in jewellery retouching is extraordinary. Every sparkle is perfectly enhanced, making our catalog look absolutely premium.",
    author: {
      name: "Sophia Rossi",
      role: "Luxury Brand Manager",
      avatar: "https://i.pravatar.cc/150?u=sophia",
    },
    infoPosition: "bottom",
  },
  {
    id: 7,
    quote: "Whether it's newborn edits or complex photo manipulation, PicEra Pro is my go-to. Their 24/7 support and consistent quality are a lifesaver for my studio.",
    author: {
      name: "James Wilson",
      role: "Studio Owner",
      avatar: "https://i.pravatar.cc/150?u=james",
    },
    infoPosition: "bottom",
  },
  {
    id: 8,
    quote: "The dust and glare removal on my product shots is flawless. My e-commerce catalog has never looked more professional and clean.",
    author: {
      name: "Rachel Moore",
      role: "Jewellery Designer",
      avatar: "https://i.pravatar.cc/150?u=rachel_moore",
    },
    infoPosition: "top",
  },
  {
    id: 9,
    quote: "I was skeptical about AI-assisted retouching, but PicEra Pro's manual refinements make all the difference. It's truly high-end artistry.",
    author: {
      name: "Antoine Dubois",
      role: "Fashion Editor",
      avatar: "https://i.pravatar.cc/150?u=antoine",
    },
    infoPosition: "bottom",
  },
  {
    id: 10,
    quote: "Their restoration service brought back a family heirloom I thought was lost forever. The colorization was subtle and perfect.",
    author: {
      name: "Thomas Wright",
      role: "Professional Genealogist",
      avatar: "https://i.pravatar.cc/150?u=thomas",
    },
    infoPosition: "top",
  },
  {
    id: 11,
    quote: "Fast, reliable, and extremely talented. They handle my high-volume wedding edits with incredible consistency every single week.",
    author: {
      name: "Jessica Lee",
      role: "Wedding Photographer",
      avatar: "https://i.pravatar.cc/150?u=jessica_lee",
    },
    infoPosition: "bottom",
  },
  {
    id: 12,
    quote: "The background removal and replacement for my luxury product line is second to none. The lighting matches are always spot on.",
    author: {
      name: "Oliver Smith",
      role: "Brand Architect",
      avatar: "https://i.pravatar.cc/150?u=oliver",
    },
    infoPosition: "top",
  },
  {
    id: 13,
    quote: "I've tried many services, but the attention to detail in skin texture at PicEra Pro is what keeps me coming back. No plastic look here.",
    author: {
      name: "Maria Garcia",
      role: "Beauty Photographer",
      avatar: "https://i.pravatar.cc/150?u=maria",
    },
    infoPosition: "bottom",
  },
  {
    id: 14,
    quote: "Their newborn edits are so gentle and sweet. They handle the delicate skin tones perfectly while keeping that natural baby look.",
    author: {
      name: "Emma Watson",
      role: "Newborn Specialist",
      avatar: "https://i.pravatar.cc/150?u=emma",
    },
    infoPosition: "top",
  },
  {
    id: 15,
    quote: "From head swapping to complex composites, they can do it all. A true extension of my creative team.",
    author: {
      name: "Ryan Cooper",
      role: "Creative Director",
      avatar: "https://i.pravatar.cc/150?u=ryan_cooper",
    },
    infoPosition: "bottom",
  },
];
