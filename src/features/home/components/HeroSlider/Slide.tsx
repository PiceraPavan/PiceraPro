"use client";

import Image from "next/image";

interface SlideProps {
  image: string;
  title?: string;
  isActive: boolean;
  priority?: boolean;
}

export const Slide: React.FC<SlideProps> = ({ image, title, isActive, priority }) => {
  return (
    <div
      className={`absolute inset-0 transition-opacity duration-1000 ease-in-out ${
        isActive ? "opacity-100 z-10" : "opacity-0 z-0"
      }`}
    >
      <Image
        src={image}
        alt={title || "Hero slide"}
        fill
        priority={priority}
        className="object-cover"
        sizes="100vw"
      />
    </div>
  );
};
