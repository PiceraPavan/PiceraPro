import * as React from "react";
import { cva, type VariantProps } from "class-variance-authority";
import { Slot } from "radix-ui";

import { cn } from "@/lib/utils";
import { Icon } from "./icons";
import { IconSvgElement } from "@hugeicons/react";

const buttonVariants = cva(
  "group/button inline-flex shrink-0 items-center justify-center rounded-sm border border-transparent bg-clip-padding text-sm font-medium whitespace-nowrap transition-all outline-none select-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 active:not-aria-[haspopup]:translate-y-px disabled:pointer-events-none disabled:opacity-50 aria-invalid:border-destructive aria-invalid:ring-3 aria-invalid:ring-destructive/20 dark:aria-invalid:border-destructive/50 dark:aria-invalid:ring-destructive/40 [&_svg]:pointer-events-none [&_svg]:shrink-0 [&_svg:not([class*='size-'])]:size-4",
  {
    variants: {
      variant: {
        default:
          "bg-primary relative border-white border-[3px] ring-[3px] ring-primary text-white hover:bg-primary/95 hover:shadow-lg transition-all active:scale-[0.98]",
        brand:
          "bg-primary relative text-white p-0 h-7 xl:h-8 rounded-md overflow-hidden flex items-center items-stretch hover:shadow-lg hover:bg-primary/95 transition-all active:scale-[0.98]",
        outline:
          "border-border bg-background hover:bg-muted hover:text-foreground aria-expanded:bg-muted aria-expanded:text-foreground dark:border-input dark:bg-input/30 dark:hover:bg-input/50",
        secondary:
          "bg-secondary text-secondary-foreground hover:bg-secondary/80 aria-expanded:bg-secondary aria-expanded:text-secondary-foreground",
        ghost:
          "hover:bg-muted hover:text-foreground aria-expanded:bg-muted aria-expanded:text-foreground dark:hover:bg-muted/50",
        destructive:
          "bg-destructive/10 text-destructive hover:bg-destructive/20 focus-visible:border-destructive/40 focus-visible:ring-destructive/20 dark:bg-destructive/20 dark:hover:bg-destructive/30 dark:focus-visible:ring-destructive/40",
        link: "text-primary underline-offset-4 hover:underline",
      },
      size: {
        default:
          "h-8 gap-1.5 px-2.5 has-data-[icon=inline-end]:pe-2 has-data-[icon=inline-start]:ps-2",
        xs: "h-6 gap-1 rounded-[min(var(--radius-md),10px)] px-2 text-xs in-data-[slot=button-group]:rounded-lg has-data-[icon=inline-end]:pe-1.5 has-data-[icon=inline-start]:ps-1.5 [&_svg:not([class*='size-'])]:size-3",
        sm: "h-7 gap-1 rounded-[min(var(--radius-md),12px)] px-2.5 text-[0.8rem] in-data-[slot=button-group]:rounded-lg has-data-[icon=inline-end]:pe-1.5 has-data-[icon=inline-start]:ps-1.5 [&_svg:not([class*='size-'])]:size-3.5",
        lg: "h-9 gap-1.5 px-2.5 has-data-[icon=inline-end]:pe-2 has-data-[icon=inline-start]:ps-2",
        icon: "size-8",
        "icon-xs":
          "size-6 rounded-[min(var(--radius-md),10px)] in-data-[slot=button-group]:rounded-lg [&_svg:not([class*='size-'])]:size-3",
        "icon-sm":
          "size-7 rounded-[min(var(--radius-md),12px)] in-data-[slot=button-group]:rounded-lg",
        "icon-lg": "size-9",
      },
    },
    defaultVariants: {
      variant: "default",
      size: "default",
    },
  },
);

function Button({
  className,
  variant = "default",
  size = "default",
  asChild = false,
  ...props
}: React.ComponentProps<"button"> &
  VariantProps<typeof buttonVariants> & {
    asChild?: boolean;
  }) {
  const Comp = asChild ? Slot.Root : "button";

  return (
    <Comp
      data-slot="button"
      data-variant={variant}
      data-size={size}
      className={cn(buttonVariants({ variant, size, className }))}
      {...props}
    />
  );
}

interface BrandButtonProps extends React.ComponentProps<typeof Button> {
  icon: IconSvgElement;
  loading?: boolean;
}

function BrandButton({
  icon: IconComponent,
  loading,
  children,
  className,
  ...props
}: BrandButtonProps) {
  return (
    <div className="inline-flex py-px pr-px  border-3 border-primary rounded-md">
      <Button
        variant="brand"
        className={cn(
          "p-0 group w-auto flex items-stretch overflow-hidden",
          className,
        )}
        {...props}
      >
        {/* Icon Container - Fixed Aspect Square */}
        <div className="bg-white aspect-square h-full flex items-center justify-center shrink-0 transition-all group-hover:bg-white/95">
          {loading ? (
            <div className="size-4 xl:size-6 border-2 border-primary/30 border-t-primary animate-spin" />
          ) : (
            <Icon
              icon={IconComponent}
              strokeWidth={2}
              className="w-5 h-5 xl:w-6 xl:h-6 text-primary transition-transform group-hover:scale-110"
            />
          )}
        </div>

        {/* Text Container - Flex Growing, bg-primary */}
        <div className="flex-1 bg-primary flex items-center rounded-r-md justify-center pr-1 xl:pr-2 text-[10px] xl:text-base font-semibold transition-all group-hover:bg-primary/90">
          {children}
        </div>
      </Button>
    </div>
  );
}

export { Button, BrandButton, buttonVariants };
