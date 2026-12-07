"use client";

import React, { useState } from "react";
import Link from "next/link";
import { cn } from "@/lib/utils";
import { Icon } from "@/components/ui/icons";
import {
  SentIcon,
  UserIcon,
  Mail01Icon,
  Message01Icon,
} from "@hugeicons/core-free-icons";
import { Button, BrandButton } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";

export function ContactForm() {
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    message: "",
    consent: false,
    newsletter: false,
  });

  const [errors, setErrors] = useState<{ [key: string]: string }>({});
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [isSuccess, setIsSuccess] = useState(false);

  const validate = () => {
    const newErrors: { [key: string]: string } = {};
    if (!formData.name.trim()) newErrors.name = "Name is required";
    if (!formData.email.trim()) {
      newErrors.email = "Email is required";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
      newErrors.email = "Invalid email format";
    }
    if (!formData.message.trim()) newErrors.message = "Message is required";
    if (!formData.consent)
      newErrors.consent = "Consent is required to submit the form";
    return newErrors;
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    const validationErrors = validate();
    if (Object.keys(validationErrors).length > 0) {
      setErrors(validationErrors);
      return;
    }

    setErrors({});
    setIsSubmitting(true);

    // Simulate API call
    await new Promise((resolve) => setTimeout(resolve, 1500));

    setIsSubmitting(false);
    setIsSuccess(true);
    setFormData({
      name: "",
      email: "",
      message: "",
      consent: false,
      newsletter: false,
    });

    // Reset success message after 5 seconds
    setTimeout(() => setIsSuccess(false), 5000);
  };

  const handleChange = (
    e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>,
  ) => {
    const { name, value, type } = e.target as HTMLInputElement;
    const val =
      type === "checkbox" ? (e.target as HTMLInputElement).checked : value;

    setFormData((prev) => ({ ...prev, [name]: val }));

    // Clear error when user starts typing or checking
    if (errors[name]) {
      setErrors((prev) => {
        const newErrors = { ...prev };
        delete newErrors[name];
        return newErrors;
      });
    }
  };

  return (
    <div className="bg-card max-w-md border border-border/50 rounded-[2rem] p-6 md:p-8 shadow-2xl shadow-primary/5 relative overflow-hidden">
      {/* Decorative background element */}
      <div className="absolute -top-24 -right-24 w-64 h-64 bg-primary/5 rounded-full blur-3xl pointer-events-none" />

      <form onSubmit={handleSubmit} className="space-y-4 relative z-10">
        <div className="space-y-1.5">
          <label
            htmlFor="name"
            className="text-[11px] font-bold tracking-wider uppercase text-muted-foreground ml-1"
          >
            Full Name
          </label>
          <div className="relative group">
            <div className="absolute left-4 top-1/2 -translate-y-1/2 text-muted-foreground group-focus-within:text-primary transition-colors z-10 pointer-events-none">
              <Icon icon={UserIcon} size={18} />
            </div>
            <Input
              id="name"
              name="name"
              type="text"
              placeholder="John Doe"
              value={formData.name}
              onChange={handleChange}
              className={cn(
                "h-11 pl-11 rounded-xl bg-background/50 border-border/60 focus-visible:ring-primary/20",
                errors.name && "border-destructive/50 ring-destructive/20",
              )}
            />
          </div>
          {errors.name && (
            <p className="text-destructive text-[10px] font-medium ml-1">
              {errors.name}
            </p>
          )}
        </div>

        <div className="space-y-1.5">
          <label
            htmlFor="email"
            className="text-[11px] font-bold tracking-wider uppercase text-muted-foreground ml-1"
          >
            Email Address
          </label>
          <div className="relative group">
            <div className="absolute left-4 top-1/2 -translate-y-1/2 text-muted-foreground group-focus-within:text-primary transition-colors z-10 pointer-events-none">
              <Icon icon={Mail01Icon} size={18} />
            </div>
            <Input
              id="email"
              name="email"
              type="email"
              placeholder="john@example.com"
              value={formData.email}
              onChange={handleChange}
              className={cn(
                "h-11 pl-11 rounded-xl bg-background/50 border-border/60 focus-visible:ring-primary/20",
                errors.email && "border-destructive/50 ring-destructive/20",
              )}
            />
          </div>
          {errors.email && (
            <p className="text-destructive text-[10px] font-medium ml-1">
              {errors.email}
            </p>
          )}
        </div>

        <div className="space-y-1.5">
          <label
            htmlFor="message"
            className="text-[11px] font-bold tracking-wider uppercase text-muted-foreground ml-1"
          >
            Your Message
          </label>
          <div className="relative group">
            <div className="absolute left-4 top-3 text-muted-foreground group-focus-within:text-primary transition-colors z-10 pointer-events-none">
              <Icon icon={Message01Icon} size={18} />
            </div>
            <Textarea
              id="message"
              name="message"
              rows={4}
              placeholder="How can we help you?"
              value={formData.message}
              onChange={handleChange}
              className={cn(
                "min-h-[100px] pl-11 pt-2.5 rounded-xl bg-background/50 border-border/60 focus-visible:ring-primary/20 resize-none",
                errors.message && "border-destructive/50 ring-destructive/20",
              )}
            />
          </div>
          {errors.message && (
            <p className="text-destructive text-[10px] font-medium ml-1">
              {errors.message}
            </p>
          )}
        </div>

        <div className="space-y-3 pt-1">
          <div className="flex items-start gap-3 group cursor-pointer">
            <div className="relative flex items-center h-5">
              <input
                id="consent"
                name="consent"
                type="checkbox"
                checked={formData.consent}
                onChange={handleChange}
                className="size-4 rounded border-border/60 text-primary focus:ring-primary/20 accent-primary cursor-pointer transition-all"
              />
            </div>
            <label
              htmlFor="consent"
              className="text-[12px] text-muted-foreground leading-relaxed cursor-pointer select-none group-hover:text-foreground transition-colors"
            >
              I consent to the processing of my data according to the{" "}
              <Link
                href="/privacy-policy"
                className="text-primary font-semibold hover:underline"
              >
                Privacy Policy
              </Link>
              . <span className="text-destructive">*</span>
            </label>
          </div>
          {errors.consent && (
            <p className="text-destructive text-[10px] font-medium ml-7">
              {errors.consent}
            </p>
          )}

          <div className="flex items-start gap-3 group cursor-pointer">
            <div className="relative flex items-center h-5">
              <input
                id="newsletter"
                name="newsletter"
                type="checkbox"
                checked={formData.newsletter}
                onChange={handleChange}
                className="size-4 rounded border-border/60 text-primary focus:ring-primary/20 accent-primary cursor-pointer transition-all"
              />
            </div>
            <label
              htmlFor="newsletter"
              className="text-[12px] text-muted-foreground leading-relaxed cursor-pointer select-none group-hover:text-foreground transition-colors"
            >
              I agree to receive special offers and deals.
            </label>
          </div>
        </div>

        <div className="pt-2">
          <BrandButton
            type="submit"
            disabled={isSubmitting}
            loading={isSubmitting}
            icon={SentIcon}
          >
            {isSuccess ? "Sent!" : "Quote"}
          </BrandButton>
        </div>

        {isSuccess && (
          <p className="text-center text-primary font-medium text-xs animate-in fade-in slide-in-from-top-2 duration-300">
            Thank you! We&apos;ll get back to you shortly.
          </p>
        )}
      </form>
    </div>
  );
}
