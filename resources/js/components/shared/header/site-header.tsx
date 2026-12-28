import { Button, buttonVariants } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuRadioGroup,
    DropdownMenuRadioItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { isAppearance, useAppearance } from '@/hooks/use-appearance';
import { edit as editDashboardProfile } from '@/routes/dashboard/profile';
import { edit as editProfile } from '@/routes/profile';
import { Link, usePage } from '@inertiajs/react';
import clsx from 'clsx';
import {
    CircleUser,
    LogOutIcon,
    Menu,
    Monitor,
    Moon,
    SettingsIcon,
    Sun,
    X,
} from 'lucide-react';
import { useState } from 'react';
import { MobileMenu } from './mobile-menu';

const eventsPath = { path: '/events', label: 'Events' };

const paths = {
    guest: [eventsPath],
    vendor: [eventsPath, { path: '/applications', label: 'Applications' }],
    organizer: [eventsPath, { path: '/dashboard', label: 'Dashboard' }],
};

export const SiteHeader = () => {
    const {
        url,
        props: {
            auth: { user },
        },
    } = usePage();
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
    const { appearance, updateAppearance } = useAppearance();
    const links = paths[user?.role ?? 'guest'];
    const profileUrl =
        user?.role === 'organizer'
            ? editDashboardProfile.url()
            : editProfile.url();

    return (
        <>
            <header className="border-border bg-card border-b">
                <div className="container flex h-16 items-center gap-8">
                    <Link
                        href="/events"
                        aria-label="StallSpot home"
                        className="focus-visible:outline-ring shrink-0 rounded-md focus-visible:outline-2 focus-visible:outline-offset-4"
                    >
                        <img
                            src="/images/logo-landscape.png"
                            className="-my-8 -ml-4 h-auto w-32 min-[400px]:-ml-1 min-[400px]:w-40 md:-ml-7 md:w-52 dark:hidden"
                            alt=""
                        />
                        <img
                            src="/images/logo-landscape-white.png"
                            className="-my-8 -ml-4 hidden h-auto w-32 min-[400px]:-ml-5 min-[400px]:w-40 md:-ml-7 md:w-52 dark:block"
                            alt=""
                        />
                    </Link>
                    <nav
                        aria-label="Main"
                        className="ml-auto hidden h-full items-center gap-8 md:flex"
                    >
                        {links.map((path) => {
                            const isCurrent = url.startsWith(path.path);

                            return (
                                <Link
                                    key={path.path}
                                    href={path.path}
                                    aria-current={
                                        isCurrent ? 'page' : undefined
                                    }
                                    className={clsx(
                                        'focus-visible:outline-ring flex h-full items-center border-b-2 px-1 pt-0.5 text-base font-medium focus-visible:outline-2 focus-visible:-outline-offset-2',
                                        isCurrent
                                            ? 'border-primary text-foreground'
                                            : 'text-muted-foreground hover:text-foreground border-transparent',
                                    )}
                                >
                                    {path.label}
                                </Link>
                            );
                        })}
                    </nav>
                    <div className="hidden md:block">
                        {user ? (
                            <DropdownMenu>
                                <DropdownMenuTrigger
                                    render={
                                        <Button
                                            variant="ghost"
                                            size="icon-lg"
                                            className="size-11 rounded-full"
                                            aria-label="Profile menu"
                                            data-test="profile-menu-trigger"
                                        >
                                            <CircleUser
                                                className="size-6"
                                                strokeWidth={1.5}
                                            />
                                        </Button>
                                    }
                                />
                                <DropdownMenuContent
                                    align="end"
                                    className="w-56"
                                >
                                    <DropdownMenuGroup className="my-1">
                                        <DropdownMenuItem
                                            inset
                                            className="cursor-pointer text-sm"
                                            render={<Link href={profileUrl} />}
                                        >
                                            <SettingsIcon />
                                            Profile
                                        </DropdownMenuItem>
                                    </DropdownMenuGroup>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuGroup className="my-1">
                                        <DropdownMenuLabel>
                                            Theme
                                        </DropdownMenuLabel>
                                        <DropdownMenuRadioGroup
                                            value={appearance}
                                            onValueChange={(value) => {
                                                if (isAppearance(value)) {
                                                    updateAppearance(value);
                                                }
                                            }}
                                        >
                                            <DropdownMenuRadioItem
                                                value="light"
                                                inset
                                                className="cursor-pointer text-sm"
                                                data-test="theme-light"
                                            >
                                                <Sun strokeWidth={1.5} />
                                                Light
                                            </DropdownMenuRadioItem>
                                            <DropdownMenuRadioItem
                                                value="dark"
                                                inset
                                                className="cursor-pointer text-sm"
                                                data-test="theme-dark"
                                            >
                                                <Moon strokeWidth={1.5} />
                                                Dark
                                            </DropdownMenuRadioItem>
                                            <DropdownMenuRadioItem
                                                value="system"
                                                inset
                                                className="cursor-pointer text-sm"
                                                data-test="theme-system"
                                            >
                                                <Monitor strokeWidth={1.5} />
                                                System
                                            </DropdownMenuRadioItem>
                                        </DropdownMenuRadioGroup>
                                    </DropdownMenuGroup>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem
                                        variant="destructive"
                                        inset
                                        className="my-1 w-full cursor-pointer text-sm"
                                        nativeButton
                                        render={
                                            <Link
                                                href="/logout"
                                                method="post"
                                                as="button"
                                            />
                                        }
                                    >
                                        <LogOutIcon />
                                        Log out
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        ) : (
                            <div className="flex items-center gap-5">
                                <Link
                                    href="/login"
                                    className="hover:text-primary text-sm font-medium underline-offset-4 hover:underline"
                                    data-test="header-login-link"
                                >
                                    Log in
                                </Link>
                                <Link
                                    href="/register"
                                    className={buttonVariants({ size: 'lg' })}
                                    data-test="header-register-link"
                                >
                                    Create account
                                </Link>
                            </div>
                        )}
                    </div>
                    <button
                        type="button"
                        onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
                        aria-label={
                            isMobileMenuOpen ? 'Close menu' : 'Open menu'
                        }
                        aria-expanded={isMobileMenuOpen}
                        className="focus-visible:outline-ring -mr-2 ml-auto flex size-11 cursor-pointer items-center justify-center rounded-md focus-visible:outline-2 focus-visible:outline-offset-2 md:hidden"
                    >
                        {isMobileMenuOpen ? (
                            <X size={24} strokeWidth={1.5} />
                        ) : (
                            <Menu size={24} strokeWidth={1.5} />
                        )}
                    </button>
                </div>
            </header>
            <div
                className={clsx('relative md:hidden', {
                    hidden: !isMobileMenuOpen,
                })}
            >
                <MobileMenu
                    paths={links}
                    isGuest={!user}
                    currentUrl={url}
                    appearance={appearance}
                    onAppearanceChange={updateAppearance}
                />
            </div>
        </>
    );
};
