import { HugeiconsIcon, HugeiconsIconProps } from "@hugeicons/react";

export function Icon({
  icon,
  size = 24,
  color = "currentColor",
  strokeWidth = 1.5,
  ...props
}: HugeiconsIconProps) {
  return (
    <HugeiconsIcon
      icon={icon}
      size={size}
      color={color}
      strokeWidth={strokeWidth}
      {...props}
    />
  );
}
