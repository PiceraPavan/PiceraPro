import Link from "next/link";
import { Button } from "@/components/ui/button";

export default function NotFound() {
  return (
    <div className="flex flex-col items-center justify-center min-h-[80vh] px-4 text-center">
      <div className="space-y-6">
        <h1 className="text-8xl md:text-9xl font-black text-primary/20 tracking-tighter">404</h1>
        <div className="space-y-2">
          <h2 className="text-3xl md:text-4xl font-bold tracking-tight">Page Not Found</h2>
          <p className="text-muted-foreground text-lg max-w-md mx-auto">
            We couldn&apos;t find the page you were looking for. It might have been moved or doesn&apos;t exist.
          </p>
        </div>
        <div className="pt-4">
          <Button asChild className="h-12 px-8 text-base rounded-xl">
            <Link href="/">
              Return Home
            </Link>
          </Button>
        </div>
      </div>
    </div>
  );
}
