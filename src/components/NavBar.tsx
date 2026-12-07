"use client";

import Link from "next/link";
import { usePathname } from "next/navigation";
import { useState, useEffect, useRef } from "react";
import {
	NAV_LINKS,
	NAV_CTA,
	BRAND,
	type NavLink,
	NAV_FREE,
} from "@/config/nav";
import { cn } from "@/lib/utils";
import { LogoPic } from "@/assets/logo";
import { ServicesMegaMenu } from "@/features/services";
import {
	Sheet,
	SheetContent,
	SheetHeader,
	SheetTitle,
	SheetDescription,
	SheetTrigger,
} from "@/components/ui/sheet";
import {
	DropdownMenu,
	DropdownMenuContent,
	DropdownMenuTrigger,
	DropdownMenuItem,
} from "@/components/ui/dropdown-menu";
import { Icon } from "./ui/icons";
import {
	ChevronDown,
	Cancel01Icon,
	UserIcon,
	Login01Icon,
	UserPlus,
	Document,
	HandPointingRight01Icon,
} from "@hugeicons/core-free-icons";
import { BrandButton, Button } from "./ui/button";

const CRM_BASE_URL =
	process.env.NEXT_PUBLIC_CRM_URL ??
	(process.env.NODE_ENV === "development"
		? "http://localhost:8000"
		: "https://crm.picera.in");
const LOGIN_URL = `${CRM_BASE_URL.replace(/\/+$/, "")}/login`;
const REGISTER_URL = `${CRM_BASE_URL.replace(/\/+$/, "")}/register`;

/* ─────────────────────────────────────────
   Logo
───────────────────────────────────────── */
function Logo() {
	return (
		<Link
			href="/"
			aria-label={`${BRAND.name} - ${BRAND.tagline} - Go to homepage`}
			className="flex items-center gap-2.5 shrink-0 scale-75 xl:scale-120 group focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring rounded-md -ml-2 xl:ml-0"
		>
			<LogoPic height={64} width={64} />
		</Link>
	);
}

/* ─────────────────────────────────────────
   Dropdown menu for links with children
───────────────────────────────────────── */
function NavDropdown({ link, isActive }: { link: NavLink; isActive: boolean }) {
	const [open, setOpen] = useState(false);
	const [isLocked, setIsLocked] = useState(false);
	const ref = useRef<HTMLLIElement>(null);

	/* Close on outside click */
	useEffect(() => {
		function handleClick(e: MouseEvent) {
			if (ref.current && !ref.current.contains(e.target as Node)) {
				setOpen(false);
				setIsLocked(false);
			}
		}
		document.addEventListener("mousedown", handleClick);
		return () => document.removeEventListener("mousedown", handleClick);
	}, []);

	const timerRef = useRef<NodeJS.Timeout | null>(null);

	/* Hover handlers for desktop */
	const onMouseEnter = () => {
		if (window.innerWidth >= 1280) {
			if (timerRef.current) clearTimeout(timerRef.current);
			if (!isLocked) setOpen(true);
		}
	};

	const onMouseLeave = () => {
		if (window.innerWidth >= 1280) {
			if (!isLocked) {
				timerRef.current = setTimeout(() => {
					setOpen(false);
				}, 150); // Small delay to allow moving to the menu
			}
		}
	};

	/* Cleanup timer on unmount */
	useEffect(() => {
		return () => {
			if (timerRef.current) clearTimeout(timerRef.current);
		};
	}, []);

	/* Close on Escape */
	useEffect(() => {
		function handleKey(e: KeyboardEvent) {
			if (e.key === "Escape") {
				setOpen(false);
				setIsLocked(false);
			}
		}
		document.addEventListener("keydown", handleKey);
		return () => document.removeEventListener("keydown", handleKey);
	}, []);

	return (
		<li
			ref={ref}
			className="relative"
			onMouseEnter={onMouseEnter}
			onMouseLeave={onMouseLeave}
		>
			<DropdownMenu open={open} onOpenChange={setOpen} modal={false}>
				<DropdownMenuTrigger asChild>
					<Button
						aria-haspopup="true"
						aria-expanded={open}
						onPointerDown={(e) => {
							// Prevent Radix from handling the pointer event which causes flickering
							if (window.innerWidth >= 1280) {
								e.preventDefault();
								if (timerRef.current) clearTimeout(timerRef.current);
								if (isLocked) {
									setIsLocked(false);
									setOpen(false);
								} else {
									setIsLocked(true);
									setOpen(true);
								}
							}
						}}
						onClick={(e) => {
							// Prevent click from triggering Radix's internal toggle
							if (window.innerWidth >= 1280) {
								e.preventDefault();
								e.stopPropagation();
							}
						}}
						variant="link"
						className={cn(
							"flex items-center uppercase tracking-wider gap-1.5 px-3 py-2 text-base font-medium transition-colors duration-150 rounded-md decoration-transparent",
							"hover:text-primary hover:no-underline focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
							isActive ? "text-primary" : "text-foreground/80",
							(open || isLocked) && "text-primary",
						)}
					>
						{link.label}
						<Icon
							icon={ChevronDown}
							className={cn(
								"size-3.5 transition-transform duration-200",
								open && "rotate-180",
							)}
						/>
					</Button>
				</DropdownMenuTrigger>

				<DropdownMenuContent
					align="center"
					className={cn(
						"z-50 rounded-2xl border border-border bg-card shadow-xl p-0",
						"animate-in fade-in slide-in-from-top-2 duration-150",
						link.label === "Services" ? "w-[50vw] max-w-2xl" : "w-72 p-1",
					)}
					onMouseEnter={onMouseEnter}
					onMouseLeave={onMouseLeave}
				>
					{link.label === "Services" ? (
						<ServicesMegaMenu onItemClick={() => setOpen(false)} />
					) : (
						<div className="flex flex-col p-1">
							{link.children!.map((child) => (
								<Link
									key={child.href}
									href={child.href}
									role="menuitem"
									onClick={() => setOpen(false)}
									className={cn(
										"flex flex-col gap-0.5 px-3 py-2.5 rounded-xl transition-colors duration-150",
										"hover:bg-primary/8 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
									)}
								>
									<span className="text-base uppercase tracking-wider font-medium text-foreground">
										{child.label}
									</span>
									{child.description && (
										<span className="text-[11px] text-muted-foreground leading-tight">
											{child.description}
										</span>
									)}
								</Link>
							))}
						</div>
					)}
				</DropdownMenuContent>
			</DropdownMenu>
		</li>
	);
}

/* ─────────────────────────────────────────
   Desktop nav links
───────────────────────────────────────── */
function DesktopNav({ pathname }: { pathname: string }) {
	return (
		<nav aria-label="Primary navigation">
			<ul role="list" className="hidden xl:flex items-center gap-1">
				{NAV_LINKS.map((link) => {
					const isActive =
						link.href === "/"
							? pathname === "/"
							: pathname.startsWith(link.href);

					if (link.children?.length) {
						return (
							<NavDropdown key={link.href} link={link} isActive={isActive} />
						);
					}

					return (
						<li key={link.href}>
							<Button
								variant="link"
								asChild
								className={cn(
									"px-3 py-2 text-base uppercase tracking-wider font-medium transition-colors duration-150 rounded-md decoration-transparent",
									"hover:text-primary hover:no-underline focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
									isActive ? "text-primary" : "text-foreground/80",
								)}
							>
								<Link
									href={link.href}
									aria-current={isActive ? "page" : undefined}
								>
									{link.label}
								</Link>
							</Button>
						</li>
					);
				})}
			</ul>
		</nav>
	);
}

/* ─────────────────────────────────────────
   Mobile drawer
───────────────────────────────────────── */
function MobileNav({ pathname }: { pathname: string }) {
	const [open, setOpen] = useState(false);

	return (
		<Sheet open={open} onOpenChange={setOpen}>
			<SheetTrigger asChild>
				<button
					aria-label={open ? "Close navigation menu" : "Open navigation menu"}
					className={cn(
						"xl:hidden flex flex-col justify-center items-center size-9 rounded-lg border border-border",
						"transition-colors hover:bg-muted focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
					)}
				>
					<span
						className={cn(
							"block w-5 h-0.5 bg-foreground transition-all duration-300",
							open && "rotate-45 translate-y-1.5",
						)}
					/>
					<span
						className={cn(
							"block w-5 h-0.5 bg-foreground my-1 transition-all duration-300",
							open && "opacity-0",
						)}
					/>
					<span
						className={cn(
							"block w-5 h-0.5 bg-foreground transition-all duration-300",
							open && "-rotate-45 -translate-y-1.5",
						)}
					/>
				</button>
			</SheetTrigger>

			<SheetContent
				side="left"
				className="p-0 w-50 backdrop-blur-md bg-white/80"
				showCloseButton={false}
			>
				<SheetHeader className="p-2 border-b border-border flex flex-row items-center justify-between">
					<SheetTitle className="text-left">
						<Logo />
					</SheetTitle>
					<SheetDescription className="sr-only">
						Navigation menu for PicEra Pro services and information.
					</SheetDescription>
					<button
						aria-label="Close navigation menu"
						onClick={() => setOpen(false)}
						className="size-8 flex items-center justify-center rounded-lg hover:bg-muted transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
					>
						<Icon icon={Cancel01Icon} size={18} />
					</button>
				</SheetHeader>

				<nav
					aria-label="Mobile navigation"
					className="flex-1 overflow-y-auto p-4"
				>
					<ul role="list" className="space-y-1">
						{NAV_LINKS.map((link) => {
							const isActive =
								link.href === "/"
									? pathname === "/"
									: pathname.startsWith(link.href);

							return (
								<li key={link.href}>
									<Link
										href={link.href}
										aria-current={isActive ? "page" : undefined}
										onClick={() => setOpen(false)}
										className={cn(
											"block px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150",
											"hover:bg-primary/8 hover:text-primary",
											"focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
											isActive
												? "bg-primary/10 text-primary font-semibold"
												: "text-foreground/80",
										)}
									>
										{link.label}
									</Link>

									{link.children && (
										<ul role="list" className="ml-2 mt-1 space-y-0.5 pl-3">
											{link.children.map((child) => (
												<li key={child.href}>
													<Link
														href={child.href}
														onClick={() => setOpen(false)}
														className={cn(
															"block px-2 py-1.5 rounded-lg text-[13px] text-muted-foreground",
															"hover:text-primary hover:bg-primary/5 transition-colors",
															"focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
														)}
													>
														{child.label}
													</Link>
												</li>
											))}
										</ul>
									)}
								</li>
							);
						})}
					</ul>
				</nav>

				<div className="p-4 border-t border-border">
					<Link
						href={NAV_CTA.href}
						onClick={() => setOpen(false)}
						className={cn(
							"block w-full text-center py-1 px-2 rounded-xl text-sm font-semibold text-white",
							"transition-all duration-200 hover:opacity-90 active:scale-[0.98]",
							"focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring",
						)}
						style={{
							background:
								"linear-gradient(135deg, var(--brand-from), var(--brand-to))",
						}}
					>
						{NAV_CTA.label}
					</Link>

					<div className="mt-4 flex flex-col gap-2">
						<a
							href={LOGIN_URL}
							onClick={() => setOpen(false)}
							className="flex items-center justify-center gap-2 w-full py-3 rounded-xl border border-border text-sm font-semibold  transition-all"
						>
							<Icon icon={Login01Icon} className="w-4 h-4" />
							Sign In
						</a>
						<a
							href={REGISTER_URL}
							onClick={() => setOpen(false)}
							className="flex items-center justify-center gap-2 w-full py-3 rounded-xl border border-primary/20 text-sm font-semibold  transition-all text-primary"
						>
							<Icon icon={UserPlus} className="w-4 h-4" />
							Sign Up
						</a>
					</div>
				</div>
			</SheetContent>
		</Sheet>
	);
}

/* ─────────────────────────────────────────
   Main Navbar — exported default
───────────────────────────────────────── */
export default function NavBar() {
	const pathname = usePathname();
	const [scrolled, setScrolled] = useState(false);
	/* Elevate on scroll */
	useEffect(() => {
		const handler = () => setScrolled(window.scrollY > 12);
		window.addEventListener("scroll", handler, { passive: true });
		handler(); // init
		return () => window.removeEventListener("scroll", handler);
	}, []);

	return (
		<header
			role="banner"
			className={cn(
				"sticky top-0 bg-background w-full z-50 transition-all duration-500 ease-in-out py-0 border-b-2  border-b-primary",
				scrolled ? "" : "shadow-sm shadow-primary",
			)}
		>
			{/* Skip-to-content for screen-readers */}
			<a
				href="#main-content"
				className={cn(
					"sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50",
					"focus:px-4 focus:py-2 focus:rounded-lg focus:bg-primary focus:text-primary-foreground",
					"focus:text-sm focus:font-medium focus:ring-1 focus:ring-ring",
				)}
			>
				Skip to main content
			</a>

			<div className="mx-auto max-w-390 px-4 sm:px-6 xl:px-8">
				<div className="relative flex h-auto items-center justify-between">
					{/* Left Side: Mobile Nav and Logo */}
					<div className="flex items-center gap-3">
						<MobileNav pathname={pathname} />
						<Logo />
					</div>

					{/* Center: Desktop Nav */}
					<div className="hidden xl:block absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
						<DesktopNav pathname={pathname} />
					</div>

					{/* Right Side: CTA Buttons and User Menu */}
					<div className="flex items-center gap-2">
						<BrandButton variant={"brand"} icon={HandPointingRight01Icon}>
							<Link
								href={NAV_FREE.href}
								aria-label="Get a quote for photo retouching services"
							>
								{NAV_FREE.label}
							</Link>
						</BrandButton>
						<BrandButton variant={"brand"} icon={Document}>
							<Link
								href={NAV_CTA.href}
								aria-label="Get a quote for photo retouching services"
							>
								{NAV_CTA.label}
							</Link>
						</BrandButton>

						<div className="hidden xl:block">
							<DropdownMenu>
								<DropdownMenuTrigger asChild>
									<button className="flex items-center justify-center w-11 h-11 rounded-full bg-muted/20 transition-all duration-300 border border-primary/20 hover:border-primary/40 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring active:scale-95 shadow-sm">
										<Icon
											icon={UserIcon}
											className="w-6.5 h-6.5 text-foreground"
										/>
									</button>
								</DropdownMenuTrigger>
								<DropdownMenuContent
									align="end"
									className="w-48 p-2 rounded-2xl bg-background border-primary/10 shadow-2xl animate-in fade-in zoom-in-95 duration-200"
								>
									<DropdownMenuItem asChild>
										<a
											href={LOGIN_URL}
											className="flex items-center gap-3 px-3 py-1.5 cursor-pointer rounded-xl transition-all duration-200 font-medium hover:bg-primary hover:text-primary-foreground focus:bg-primary focus:text-primary-foreground"
										>
											<Icon icon={Login01Icon} className="w-5 h-5" />
											Sign In
										</a>
									</DropdownMenuItem>
									<DropdownMenuItem asChild>
										<a
											href={REGISTER_URL}
											className="flex items-center gap-3 px-3 py-1.5 cursor-pointer rounded-xl transition-all duration-200 font-medium hover:bg-primary hover:text-primary-foreground focus:bg-primary focus:text-primary-foreground"
										>
											<Icon icon={UserPlus} className="w-5 h-5" />
											Sign Up
										</a>
									</DropdownMenuItem>
								</DropdownMenuContent>
							</DropdownMenu>
						</div>
					</div>
				</div>
			</div>
		</header>
	);
}
