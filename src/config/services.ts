import { Service, ServicesPageConfig } from "@/types/services";

export const SERVICES: Record<string, Service> = {
  wedding: {
    id: "wedding",
    title: "Wedding Photo Editing",
    href: "/services/wedding",
    description: "Romantic cinematic edits",
    image: "/services_thumbnail/drop-wedding.webp",
    heroSlides: [
      {
        image: "/banner/Jwellery-Banner-2400x740-1.webp",
        title: "Wedding Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
    ],
    overview: {
      title: "Wedding Perfection",
      content:
        "Capture the magic of your special day. We provide cinematic color grading, skin retouching, and background cleanup to make every wedding photo timeless.",
    },
    showcase: [
      {
        id: "wedding-main",
        title: "Wedding Photo Editing",
        price: "$8",
        description:
          "Get beautifully enhanced wedding photos for just per photo! Our expert team brings a romantic, cinematic touch to your special moments by refining colors, enhancing lighting, and perfecting backgrounds — all at an affordable price. \nWe deliver fast, high-quality results that preserve the charm and emotion of your big day.",
        includes: [
          "Stylized color correction",
          "Professional airbrushing",
          "Skin texture retouching",
          "Wrinkle removal from clothing",
          "Lighting adjustments and enhancements",
        ],
        before: "/services/wedding/wedding-1-before.webp",
        after: "/services/wedding/wedding-1-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "w1",
        before: "/services/wedding/wedding-1-before.webp",
        after: "/services/wedding/wedding-1-after.webp",
        title: "Romantic Glow",
      },
      {
        id: "w2",
        before: "/services/wedding/wedding-2-before.webp",
        after: "/services/wedding/wedding-2-after.webp",
        title: "Detail Focus",
      },
      {
        id: "w3",
        before: "/services/wedding/wedding-3-before.webp",
        after: "/services/wedding/wedding-3-after.webp",
        title: "Portrait Retouch",
      },
      {
        id: "w4",
        before: "/services/wedding/wedding-4-before.webp",
        after: "/services/wedding/wedding-4-after.webp",
        title: "Skin Smoothing",
      },
    ],
    pricing: {
      title: "Wedding Photo Editing Pricing",
      description: "Professional pricing for timeless wedding photo editing.",
      plans: [
        {
          name: "Standard",
          price: "$8",
          description: "Professional wedding photo editing.",
          features: [
            "Cinematic Grading",
            "Skin Retouching",
            "Object Removal",
            "Lighting Correction",
          ],
          isPopular: true,
        },
      ],
    },
  },
  "real-estate": {
    id: "real-estate",
    title: "Real Estate Photo Editing",
    href: "/services/real-estate",
    description: "Sky replacement & de-clutter",
    image: "/services_thumbnail/drop-realestate.webp",
    heroSlides: [
      {
        image: "/picera/Banner3.webp",
        title: "Real Estate Enhancement",
        description: "Make your properties stand out with stunning visuals.",
      },
    ],
    overview: {
      title: "Sell Faster with Better Photos",
      content:
        "High-quality real estate photography is essential for attracting buyers. We provide expert editing to make every room look perfect.",
    },
    showcase: [
      {
        id: "real-estate-main",
        title: "Real Estate Photo Editing",
        price: "$2",
        description:
          "Starting at just per photo, showcase your properties in their best light to attract potential buyers fast. Our expert editors enhance interiors and exteriors with precise adjustments, delivering polished, market-ready images that sell. \nFrom correcting perspectives to replacing skies, we make every detail count to give your listings a competitive edge.",
        includes: [
          "Horizon straightening for balanced perspectives",
          "Natural and vibrant sky replacements",
          "Lawn and garden touch-ups for curb appeal",
          "Removal of distracting objects and clutter",
          "Window reflections editing and cut-outs",
        ],
        before: "/services/real-estate-photo/real-estate-photo-1-before.webp",
        after: "/services/real-estate-photo/real-estate-photo-1-after.webp",
        hideViewMore: true,
      },
      {
        id: "real-estate-interior",
        title: "Interior Enhancement",
        price: "$2",
        isReversed: true,
        description:
          "Showcase every room in its best light with professional interior retouching.",
        includes: [
          "HDR blending",
          "Color balancing",
          "Window masking",
          "Lens correction",
        ],
        before: "/services/real-estate-photo/real-estate-photo-2-before.webp",
        after: "/services/real-estate-photo/real-estate-photo-2-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "re1",
        before: "/services/real-estate-photo/real-estate-photo-1-before.webp",
        after: "/services/real-estate-photo/real-estate-photo-1-after.webp",
        title: "Day to Dusk",
      },
      {
        id: "re2",
        before: "/services/real-estate-photo/real-estate-photo-2-before.webp",
        after: "/services/real-estate-photo/real-estate-photo-2-after.webp",
        title: "Interior Enhancement",
      },
      {
        id: "re3",
        before: "/services/real-estate-photo/real-estate-photo-3-before.webp",
        after: "/services/real-estate-photo/real-estate-photo-3-after.webp",
        title: "Virtual Staging",
      },
      {
        id: "re4",
        before: "/services/real-estate-photo/real-estate-photo-4-before.webp",
        after: "/services/real-estate-photo/real-estate-photo-4-after.webp",
        title: "Sky Replacement",
      },
    ],
    pricing: {
      title: "Real Estate Pricing",
      description: "Volume-based pricing for real estate professionals.",
      plans: [
        {
          name: "Basic",
          price: "$2",
          description: "Essential edits for real estate listings.",
          features: [
            "HDR Blending",
            "Lens Correction",
            "Sky Replacement",
            "24h Turnaround",
          ],
          isPopular: true,
        },
      ],
    },
  },
  portrait: {
    id: "portrait",
    title: "Portrait Photo Editing",
    href: "/services/portrait",
    description: "Refined professional portraits",
    image: "/services_thumbnail/drop-portrait.webp",
    heroSlides: [
      {
        image: "/picera/Banner1.webp",
        title: "Portrait Retouching",
        description:
          "Flawless skin and beauty editing for professional results.",
      },
      {
        image: "/picera/Banner1.webp",
        title: "Portrait Retouching",
        description:
          "Flawless skin and beauty editing for professional results.",
      },
      {
        image: "/picera/Banner1.webp",
        title: "Portrait Retouching",
        description:
          "Flawless skin and beauty editing for professional results.",
      },
      {
        image: "/picera/Banner1.webp",
        title: "Portrait Retouching",
        description:
          "Flawless skin and beauty editing for professional results.",
      },
    ],
    overview: {
      title: "Elevate Your Portraits",
      content:
        "Get stunning, professionally edited portraits for just per photo! Our expert retouchers enhance body shapes and skin texture, eliminate imperfections, and deliver a polished yet natural look that highlights your subject's best features. \nWe focus on creating realistic and refined portrait enhancements with careful attention to detail.",
    },
    showcase: [
      {
        id: "portrait-main",
        title: "Portrait Photo Editing",
        price: "$6",
        description:
          "Get stunning, professionally edited portraits for just per photo! Our expert retouchers enhance body shapes and skin texture, eliminate imperfections, and deliver a polished yet natural look that highlights your subject’s best features. \nWe focus on creating realistic and refined portrait enhancements with careful attention to detail. Our services include:",
        includes: [
          "Color correction and enhancement",
          "Skin smoothing and tone refinement",
          "Removal of blemishes and stray hairs",
          "Makeup correction and enhancement",
        ],
        before: "/services/portrait/portrait-16-before.webp",
        after: "/services/portrait/portrait-16-after.webp",
        hideViewMore: true,
      },
      {
        id: "portrait-main",
        title: "Portrait Photo Editing",
        price: "$6",
        isReversed: true,
        description:
          "We enhance body shapes and skin texture, making your models look realistically edited.",
        includes: [
          "Color adjustment",
          "Skin smoothing",
          "Blemishes removal",
          "Make-up correction",
        ],
        before: "/services/portrait/portrait-17-before.webp",
        after: "/services/portrait/portrait-17-after.webp",
        hideViewMore: true,
      },
      {
        id: "portrait-main",
        title: "Portrait Photo Editing",
        price: "$6",
        isReversed: false,
        description:
          "We enhance body shapes and skin texture, making your models look realistically edited.",
        includes: [
          "Color adjustment",
          "Skin smoothing",
          "Blemishes removal",
          "Make-up correction",
        ],
        before: "/services/portrait/portrait-18-before.webp",
        after: "/services/portrait/portrait-18-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "p1",
        before: "/services/portrait/portrait-1-before.webp",
        after: "/services/portrait/portrait-1-after.webp",
        title: "Skin Retouching",
      },
      {
        id: "p2",
        before: "/services/portrait/portrait-2-before.webp",
        after: "/services/portrait/portrait-2-after.webp",
        title: "Beauty Edit",
      },
      {
        id: "p3",
        before: "/services/portrait/portrait-3-before.webp",
        after: "/services/portrait/portrait-3-after.webp",
        title: "Color Correction",
      },
      {
        id: "p4",
        before: "/services/portrait/portrait-4-before.webp",
        after: "/services/portrait/portrait-4-after.webp",
        title: "Facial Enhancement",
      },
      {
        id: "p5",
        before: "/services/portrait/portrait-5-before.webp",
        after: "/services/portrait/portrait-5-after.webp",
        title: "High-end Retouch",
      },
      {
        id: "p6",
        before: "/services/portrait/portrait-6-before.webp",
        after: "/services/portrait/portrait-6-after.webp",
        title: "Model Retouching",
      },
    ],
    pricing: {
      title: "Portrait Pricing",
      description:
        "Simple and fair pricing for professional portrait retouching.",
      plans: [
        {
          name: "Standard",
          price: "$6",
          description: "High-end skin retouching and color correction.",
          features: [
            "Skin Smoothing",
            "Blemish Removal",
            "Eye Brightening",
            "Color Grading",
          ],
          isPopular: true,
        },
      ],
    },
  },
  body: {
    id: "body",
    title: "Body Retouching",
    href: "/services/body",
    description: "Flawless figure enhancements",
    image: "/services_thumbnail/drop-body.webp",
    heroSlides: [
      {
        image: "/banner/Body-Banner-2400x740-1.webp",
        title: "Body Retouching",
        description:
          "Professional figure enhancements for a flawless, natural look.",
      },
    ],
    overview: {
      title: "Body Photo Editing",
      content:
        "Make your model's figure look flawless and stunning with our expert editing. We remove skin and body imperfections, reshape body parts, enhance muscle size, and refine makeup for a polished, natural finish. \nOur professional editors use high-end techniques to deliver beautifully enhanced results.",
    },
    showcase: [
      {
        id: "body-1",
        title: "Body Photo Editing",
        price: "$8",
        description:
          "Only per photo! Make your model’s figure look flawless and stunning with our expert editing. We remove skin and body imperfections, reshape body parts, enhance muscle size, and refine makeup for a polished, natural finish. \nOur professional editors use high-end techniques to deliver beautifully enhanced results.",
        includes: [
          "Airbrushing and skin enhancement",
          "Body slimming and curve refinement",
          "Dodge & Burn for detailed tone enhancement",
          "Breast enhancement (on request)",
        ],
        before: "/services/body/body-1-before.webp",
        after: "/services/body/body-1-after.webp",
        hideViewMore: true,
      },
      {
        id: "body-2",
        title: "Advanced Skin Retouching",
        price: "$8",
        isReversed: true,
        description:
          "High-end skin retouching for a professional and polished finish.",
        includes: [
          "Texture preservation",
          "Even skin tones",
          "Shadow balancing",
          "Detail enhancement",
        ],
        before: "/services/body/body-2-before.webp",
        after: "/services/body/body-2-after.webp",
        hideViewMore: true,
      },
      {
        id: "body-3",
        title: "Pro Figure Retouching",
        price: "$8",
        description:
          "Expert adjustments to body proportions for a stunning presentation.",
        includes: [
          "Posture correction",
          "Muscle definition",
          "Wrinkle removal",
          "Background cleanup",
        ],
        before: "/services/body/body-3-before.webp",
        after: "/services/body/body-3-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "b1",
        before: "/services/body/body-1-before.webp",
        after: "/services/body/body-1-after.webp",
        title: "Figure Shaping",
      },
      {
        id: "b2",
        before: "/services/body/body-2-before.webp",
        after: "/services/body/body-2-after.webp",
        title: "Skin Smoothing",
      },
      {
        id: "b3",
        before: "/services/body/body-3-before.webp",
        after: "/services/body/body-3-after.webp",
        title: "Contouring",
      },
      {
        id: "b4",
        before: "/services/body/body-4-before.webp",
        after: "/services/body/body-4-after.webp",
        title: "Texture Preservation",
      },
    ],
    pricing: {
      title: "Body Retouching Pricing",
      description: "Simple and fair pricing for professional body enhancement.",
      plans: [
        {
          name: "Standard",
          price: "$8",
          description: "Professional body retouching services.",
          features: [
            "Figure Shaping",
            "Skin Smoothing",
            "Blemish Removal",
            "Color Grading",
          ],
          isPopular: true,
        },
      ],
    },
  },
  newborn: {
    id: "newborn",
    title: "Newborn Photo Editing",
    href: "/services/newborn",
    description: "Gentle, natural baby portraits",
    image: "/services_thumbnail/drop-newborn.webp",
    heroSlides: [
      {
        image: "/banner/Jwellery-Banner-2400x740-1.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-2.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-3.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-4.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-5.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-6.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-7.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-8.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-9.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-10.webp",
        title: "Newborn Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
    ],
    overview: {
      title: "Newborn Photo Editing",
      content:
        "Capture the innocence and beauty of your newborn with professionally edited photos — starting at just $8 per image. Our expert retouchers gently enhance every detail while preserving the baby's natural charm. \nWe specialize in subtle, high-quality edits that turn ordinary baby photos into timeless keepsakes. Perfect for albums, announcements, or framing your precious moments.",
    },
    showcase: [
      {
        id: "newborn-main",
        title: "Newborn Photo Editing",
        price: "$8",
        description:
          "Capture the innocence and beauty of your newborn with professionally edited photos — starting at just $8 per image. Our expert retouchers gently enhance every detail while preserving the baby’s natural charm. \nWe specialize in subtle, high-quality edits that turn ordinary baby photos into timeless keepsakes. Perfect for albums, announcements, or framing your precious moments.",
        includes: [
          "Soft skin tone enhancement and natural airbrushing",
          "Correction of redness, blotches, and color balance",
          "Gentle retouching of facial features (eyes, cheeks, nose)",
          "Removal of distracting props or objects",
        ],
        before: "/services/newborn/newborn-1-before.webp",
        after: "/services/newborn/newborn-1-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "n1",
        before: "/services/newborn/newborn-1-before.webp",
        after: "/services/newborn/newborn-1-after.webp",
        title: "Gentle Skin Retouch",
      },
    ],
    pricing: {
      title: "Newborn Photo Editing Pricing",
      description: "Premium pricing for gentle newborn photo editing.",
      plans: [
        {
          name: "Standard",
          price: "$8",
          description: "Professional newborn photo editing.",
          features: [
            "Skin Smoothing",
            "Blemish Removal",
            "Color Correction",
            "Natural Enhancement",
          ],
          isPopular: true,
        },
      ],
    },
  },
  manipulation: {
    id: "manipulation",
    title: "Photo Manipulation",
    href: "/services/manipulation",
    description: "Composites & creative collages",
    image: "/services_thumbnail/drop-photo-manipulation.webp",
    heroSlides: [
      {
        image: "/banner/Manipulation-Banner-2400x740-1.webp",
        title: "Photo Manipulation",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Manipulation-Banner-2400x740-2.webp",
        title: "Photo Manipulation",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Manipulation-Banner-2400x740-3.webp",
        title: "Photo Manipulation",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Manipulation-Banner-2400x740-4.webp",
        title: "Photo Manipulation",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Manipulation-Banner-2400x740-5.webp",
        title: "Photo Manipulation",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Manipulation-Banner-2400x740-6.webp",
        title: "Photo Manipulation",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
    ],
    overview: {
      title: "Creative Artistry",
      content:
        "Push the boundaries of reality. Our photo manipulation services combine technical skill with creative vision to produce stunning, one-of-a-kind compositions.",
    },
    showcase: [
      {
        id: "manipulation-main",
        title: "Photo Manipulation",
        price: "$6.99",
        description:
          "Starting at just $6.99 per photo, unleash your creativity with unique and imaginative photo manipulations. From surreal collages to artistic transformations, we turn your ideas into eye-catching visuals that entertain and inspire. \nWhether you want to swap faces, replace backgrounds, or create stunning photomontages, our skilled editors bring your vision to life with precision and flair.",
        includes: [
          "Custom photomontages and collage creation",
          "Background removal and creative replacement",
          "Object insertion and replacement",
          "Head and face swapping",
        ],
        before: "/services/photo-manupulation/photo-manupulation-1-before.webp",
        after: "/services/photo-manupulation/photo-manupulation-1-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "m1",
        before: "/services/photo-manupulation/photo-manupulation-1-before.webp",
        after: "/services/photo-manupulation/photo-manupulation-1-after.webp",
        title: "Creative Composite",
      },
    ],
    pricing: {
      title: "Photo Manipulation Pricing",
      description: "Creative pricing for complex photo manipulation.",
      plans: [
        {
          name: "Standard",
          price: "$8",
          description: "Professional photo manipulation.",
          features: [
            "Background Replacement",
            "Object Integration",
            "Creative Effects",
            "Lighting Matching",
          ],
          isPopular: true,
        },
      ],
    },
  },
  restoration: {
    id: "restoration",
    title: "Photo Restoration",
    href: "/services/restoration",
    description: "Revive damaged memories",
    image: "/services_thumbnail/drop-photo-restoration.webp",
    heroSlides: [
      {
        image: "/banner/Restoration-Banner-2400x740-1.webp",
        title: "Photo Restoration",
        description: "Bring your precious memories back to life.",
      },
      {
        image: "/banner/Restoration-Banner-2400x740-2.webp",
        title: "Photo Restoration",
        description: "Bring your precious memories back to life.",
      },
    ],
    overview: {
      title: "Preserve Your History",
      content:
        "We restore water-damaged, torn, and faded photos to their former glory.",
    },
    showcase: [
      {
        id: "restoration-main",
        title: "Photo Restoration",
        price: "$30",
        description:
          "Only per photo. We will bring your memories back to life.\nColorize an old family photo or restore a photo damaged by time/water/fire.",
        includes: [
          "Restoring water-damaged areas",
          "Repairing torn parts",
          "Deleting stains",
          "Face retouching",
        ],
        before: "/services/restoration/restoration-8-before.webp",
        after: "/services/restoration/restoration-8-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "rs1",
        before: "/services/restoration/restoration-1-before.webp",
        after: "/services/restoration/restoration-1-after.webp",
        title: "Color Correction",
      },
      {
        id: "rs2",
        before: "/services/restoration/restoration-2-before.webp",
        after: "/services/restoration/restoration-2-after.webp",
        title: "Damage Repair",
      },
      {
        id: "rs3",
        before: "/services/restoration/restoration-3-before.webp",
        after: "/services/restoration/restoration-3-after.webp",
        title: "Face Sharpening",
      },
      {
        id: "rs4",
        before: "/services/restoration/restoration-4-before.webp",
        after: "/services/restoration/restoration-4-after.webp",
        title: "B&W to Color",
      },
      {
        id: "rs5",
        before: "/services/restoration/restoration-5-before.webp",
        after: "/services/restoration/restoration-5-after.webp",
        title: "Background Cleaning",
      },
      {
        id: "rs6",
        before: "/services/restoration/restoration-6-before.webp",
        after: "/services/restoration/restoration-6-after.webp",
        title: "Texture Recovery",
      },
    ],
    pricing: {
      title: "Restoration Pricing",
      description: "Specialized pricing for complex restoration work.",
      plans: [
        {
          name: "Restoration",
          price: "$15",
          description: "Comprehensive repair and enhancement.",
          features: [
            "Tear Repair",
            "Stain Removal",
            "Color Correction",
            "Face Reconstruction",
          ],
          isPopular: true,
        },
      ],
    },
  },
  product: {
    id: "product",
    title: "Product Photo Editing",
    href: "/services/product",
    description: "E-commerce ready visuals",
    image: "/services_thumbnail/drop-product.webp",
    heroSlides: [
      {
        image: "/banner/Product-Banner-2400x740-1.webp",
        title: "Product Photo Editing",
        description: "Professional e-commerce visuals that drive sales.",
      },
      {
        image: "/banner/Product-Banner-2400x740-2.webp",
        title: "Product Photo Editing",
        description: "Flawless product retouching for any platform.",
      },
    ],
    overview: {
      title: "E-commerce Ready Visuals",
      content:
        "Our product photo editing services are designed to make your items stand out. From background removal to color correction, we ensure your products look their best for online marketplaces.",
    },
    showcase: [
      {
        id: "product-main",
        title: "Product Photo Editing",
        price: "$1.50",
        description:
          "Want your product images to stand out and sell more? For just per photo, we transform ordinary shots into high-converting visuals that grab attention and build buyer trust. \nWhether you're launching a brand or scaling your e-commerce store, our editing services ensure your products look clean, professional, and marketplace-ready.",
        includes: [
          "Perfect lighting and color adjustments to match your brand",
          "High-end shadow creation for a realistic, polished finish",
          "Ghost mannequin effect for clothing and fashion items",
          "Dust, glare, and noise removal for crystal-clear images",
        ],
        before: "/services/product/product-5-before.webp",
        after: "/services/product/product-5-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-handbag",
        title: "Handbag Photo Editing",
        price: "$1.50",
        isReversed: true,
        description: "Highlighting texture and detail for luxury accessories.",
        includes: [
          "Detail enhancement",
          "Shape correction",
          "Stain removal",
          "Color balancing",
        ],
        before: "/services/product/product-7-before.webp",
        after: "/services/product/product-7-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-wooden-drawer",
        title: "Furniture Retouching",
        price: "$1.50",
        description: "Professional furniture presentation with natural tones.",
        includes: [
          "Texture enhancement",
          "Dust removal",
          "Perspective fix",
          "Lighting adjustment",
        ],
        before: "/services/product/product-11-before.webp",
        after: "/services/product/product-11-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-cable-box",
        title: "Electronics Packaging",
        price: "$1.50",
        isReversed: true,
        description: "Crisp and clear electronics product shots.",
        includes: [
          "Reflection removal",
          "Label clarity",
          "Box cleanup",
          "Contrast adjustment",
        ],
        before: "/services/product/product-3-before.webp",
        after: "/services/product/product-3-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-wire-stand",
        title: "Kitchenware Editing",
        price: "$1.50",
        description: "Clean and polished metal surfaces for kitchen items.",
        includes: [
          "Metal polishing",
          "White balance",
          "Path creation",
          "Ghost mannequin fix",
        ],
        before: "/services/product/product-10-before.webp",
        after: "/services/product/product-10-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-motorcycle",
        title: "Automotive Retouching",
        price: "$5",
        isReversed: true,
        description: "High-end editing for vehicles and complex machinery.",
        includes: [
          "Complex masking",
          "Reflection control",
          "Color grading",
          "Detail sharpening",
        ],
        before: "/services/product/product-9-before.webp",
        after: "/services/product/product-9-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-fashion-model",
        title: "Fashion Photography",
        price: "$2",
        description: "Elegant fashion editing for catalogs and lookbooks.",
        includes: [
          "Wrinkle removal",
          "Model retouching",
          "Color matching",
          "Background cleanup",
        ],
        before: "/services/product/product-6-before.webp",
        after: "/services/product/product-6-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-children-puzzle",
        title: "Toy & Games Editing",
        price: "$1.50",
        isReversed: true,
        description: "Vibrant and appealing visuals for children's products.",
        includes: [
          "Saturation boost",
          "Cleanup",
          "Edge smoothing",
          "Shadow drop",
        ],
        before: "/services/product/product-4-before.webp",
        after: "/services/product/product-4-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-mannequin-tshirt",
        title: "Apparel Retouching",
        price: "$1.50",
        description: "Professional ghost mannequin and apparel editing.",
        includes: [
          "Ghost mannequin",
          "Symmetry adjustment",
          "Color correction",
          "Ironing effect",
        ],
        before: "/services/product/product-8-before.webp",
        after: "/services/product/product-8-after.webp",
        hideViewMore: true,
      },
      {
        id: "product-bicycle",
        title: "Sports Equipment",
        price: "$2",
        isReversed: true,
        description: "Detailed editing for sports and outdoor gear.",
        includes: [
          "Complex background",
          "Chain/spoke cleanup",
          "Color enhancement",
          "Lighting fix",
        ],
        before: "/services/product/product-2-before.webp",
        after: "/services/product/product-2-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "pr1",
        before: "/services/product/product-5-before.webp",
        after: "/services/product/product-5-after.webp",
        title: "Coffee Mug Retouch",
      },
      {
        id: "pr2",
        before: "/services/product/product-7-before.webp",
        after: "/services/product/product-7-after.webp",
        title: "Handbag Edit",
      },
      {
        id: "pr3",
        before: "/services/product/product-11-before.webp",
        after: "/services/product/product-11-after.webp",
        title: "Furniture Restoration",
      },
      {
        id: "pr4",
        before: "/services/product/product-3-before.webp",
        after: "/services/product/product-3-after.webp",
        title: "Electronics Cleanup",
      },
    ],
    pricing: {
      title: "Product Pricing",
      description: "Scalable pricing for e-commerce and retail brands.",
      plans: [
        {
          name: "Standard",
          price: "$1.50",
          description:
            "Professional product retouching and background removal.",
          features: [
            "Background Removal",
            "Color Correction",
            "Natural Shadow",
            "Basic Cleanup",
          ],
          isPopular: true,
        },
      ],
    },
  },
  jewellery: {
    id: "jewellery",
    title: "Jewellery Photo Editing",
    href: "/services/jewellery",
    description: "Sparkle & precision colour",
    image: "/services_thumbnail/drop-jewellery.webp",
    heroSlides: [
      {
        image: "/banner/Jwellery-Banner-2400x740-1.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-2.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-3.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-4.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-5.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-6.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-7.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-8.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-9.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
      {
        image: "/banner/Jwellery-Banner-2400x740-10.webp",
        title: "Jewellery Photo Editing",
        description: "Unmatched sparkle and precision for your luxury items.",
      },
    ],
    overview: {
      title: "Luxury Precision",
      content:
        "Jewellery requires a special touch. We focus on brilliance, reflections, and color accuracy to make your products shine.",
    },
    showcase: [
      {
        id: "jewellery-main",
        title: "Jewellery Photo Editing",
        price: "$5",
        description:
          "Starting at just per photo, make your jewelry images sparkle with brilliance and perfection. Our expert editors enhance every gem, smooth metal surfaces, and flawlessly correct colors to highlight your pieces' true beauty. \nWe carefully remove unwanted reflections and distractions while creating stunning backgrounds that put your jewelry in the spotlight.",
        includes: [
          "Precise background removal and replacement",
          "Brilliance and shine enhancement for gemstones",
          "Accurate color correction and vibrance boost",
          "Reflection and glare removal for crystal-clear images",
          "Metal surface smoothing for a polished finish",
        ],
        before: "/services/jewellery/jewellery-1-before.webp",
        after: "/services/jewellery/jewellery-1-after.webp",
        hideViewMore: true,
      },
    ],
    pricing: {
      title: "Jewellery Pricing",
      description: "Premium pricing for high-precision jewellery editing.",
      plans: [
        {
          name: "Standard",
          price: "$8",
          description: "Professional jewellery retouching.",
          features: [
            "Stone Enhancement",
            "Metal Polishing",
            "Background Removal",
            "Shadow Creation",
          ],
          isPopular: true,
        },
      ],
    },
    gallery: [
      {
        id: "j1",
        before: "/services/jewellery/jewellery-1-before.webp",
        after: "/services/jewellery/jewellery-1-after.webp",
        title: "Diamond Sparkle",
      },
    ],
  },
  "photo-editing": {
    id: "photo-editing",
    title: "Photo Editing",
    href: "/services/photo-editing",
    description: "Skin, body & tone retouching",
    image: "/services_thumbnail/drop-portrait.webp", // Needs correct thumbnail if different
    heroSlides: [
      {
        image: "/banner/Photo-Banner-2400x740-1.webp",
        title: "Photo Editing",
        description: "Professional skin, body, and tone retouching.",
      },
      {
        image: "/banner/Photo-Banner-2400x740-2.webp",
        title: "Photo Editing",
        description: "Expert color grading and detail enhancement.",
      },
    ],
    overview: {
      title: "Expert Retouching",
      content:
        "We provide comprehensive photo editing services, from basic color correction to advanced skin and body retouching, ensuring every image is perfect.",
    },
    showcase: [
      {
        id: "photo-editing-main",
        title: "Photo Editing Services",
        price: "$6",
        description:
          "Transform your images for just per photo! Our expert photo editing team enhances every detail to deliver flawless, high-quality results that elevate your personal or professional visuals. \nWe offer comprehensive editing solutions designed to bring out the best in your photos, including:",
        includes: [
          "Skin smoothing and tone correction",
          "Body contouring and slimming",
          "Muscle definition enhancement",
          "Makeup refinement and adjustments",
        ],
        before: "/services/photo-editing/photo-editing-1-before.webp",
        after: "/services/photo-editing/photo-editing-1-after.webp",
        hideViewMore: true,
      },
    ],
    gallery: [
      {
        id: "pe1",
        before: "/services/photo-editing/photo-editing-1-before.webp",
        after: "/services/photo-editing/photo-editing-1-after.webp",
        title: "Tone Enhancement",
      },
    ],
    pricing: {
      title: "Photo Editing Pricing",
      description: "Competitive pricing for expert retouching services.",
      plans: [
        {
          name: "Basic",
          price: "$4",
          description: "Basic photo editing services.",
          features: ["Color Correction", "Cropping", "Fast Delivery"],
        },
        {
          name: "Standard",
          price: "$6",
          description: "Professional photo editing services.",
          features: [
            "Skin Retouching",
            "Color Correction",
            "Basic Manipulation",
            "Fast Delivery",
          ],
          isPopular: true,
        },
        {
          name: "Premium",
          price: "$8",
          description: "Basic photo editing services.",
          features: ["Color Correction", "Cropping", "Fast Delivery"],
        },
      ],
    },
  },
  photobook: {
    id: "photobook",
    title: "PhotoBook",
    href: "/services/photobook",
    description: "Beautifully designed photo albums",
    image: "/services_thumbnail/drop-photobook.webp",
    heroSlides: [
      {
        image: "/banner/Jwellery-Banner-2400x740-1.webp",
        title: "PhotoBook Design",
        description:
          "Create timeless memories with custom designed photobooks.",
      },
    ],
    overview: {
      title: "Timeless Albums",
      content:
        "We transform your digital memories into beautiful, professionally designed photobooks that you can cherish forever.",
    },
    showcase: [],
    gallery: [],
    pricing: {
      title: "PhotoBook Pricing",
      description: "Custom pricing based on design complexity and page count.",
      plans: [
        {
          name: "Design Only",
          price: "Custom",
          description: "Professional layout and design for your photos.",
          features: [
            "Custom Layout",
            "Unlimited Photos",
            "Digital Proofs",
            "Fast Delivery",
          ],
        },
      ],
    },
  },
  video: {
    id: "video",
    title: "Video Editing",
    href: "/services/video",
    description: "Professional cinematic video editing",
    image: "/services_thumbnail/drop-video-editing.webp",
    heroSlides: [
      {
        image: "/banner/Jwellery-Banner-2400x740-2.webp",
        title: "Video Editing Services",
        description:
          "Cinematic storytelling through professional video editing.",
      },
    ],
    overview: {
      title: "Cinematic Quality",
      content:
        "From social media clips to full-length wedding videos, we provide expert editing to make your footage stand out.",
    },
    showcase: [],
    gallery: [],
    pricing: {
      title: "Video Pricing",
      description: "Project-based pricing for professional video editing.",
      plans: [
        {
          name: "Basic Edit",
          price: "Custom",
          description: "Simple cuts and color grading for short clips.",
          features: [
            "Color Correction",
            "Audio Sync",
            "Basic Transitions",
            "1080p Export",
          ],
        },
      ],
    },
  },
};

/** Derived list for navigation components to maintain a specific display order */
export const SERVICES_LIST: Service[] = [
  SERVICES.wedding,
  SERVICES["real-estate"],
  SERVICES.product,
  SERVICES.jewellery,
  SERVICES["photo-editing"],
  SERVICES.portrait,
  SERVICES.manipulation,
  SERVICES.restoration,
  SERVICES.newborn,
  SERVICES.body,
  SERVICES.photobook,
  SERVICES.video,
];

/** General configuration for the main services overview page */
export const GENERAL_SERVICES_CONFIG: ServicesPageConfig = {
  heroSlides: [
    {
      image: "/picera/Banner5.webp",
      title: "Our Professional Services",
      description:
        "Comprehensive photo editing solutions tailored to your needs.",
    },
  ],
  overview: {
    title: "What to Expect",
    content:
      "We provide high-end photo retouching services with a focus on quality and detail. Our team of expert retouchers works tirelessly to ensure your photos look their best.",
  },
  showcase: [],
  pricing: {
    title: "Transparent Pricing",
    description: "Choose the plan that best fits your needs and budget.",
    plans: [],
  },
};
