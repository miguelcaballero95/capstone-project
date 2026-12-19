import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Link, usePage } from '@inertiajs/react';
import clsx from 'clsx';
import { CircleUser, LogOutIcon, Menu, SettingsIcon, X } from 'lucide-react';
import { useState } from 'react';
import { MobileMenu } from './mobile-menu';

const paths = [
    {
        path: '/events',
        label: 'Events',
    },
    {
        path: '/applications',
        label: 'Applications',
    },
];

export const SiteHeader = () => {
    const { url } = usePage();
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);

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
                            src="/images/logo-landscape-white.png"
                            className="-my-8 -ml-4 h-auto w-32 min-[400px]:-ml-5 min-[400px]:w-40 md:-ml-7 md:w-52"
                            alt=""
                        />
                    </Link>
                    <nav
                        aria-label="Main"
                        className="hidden h-full flex-1 items-center gap-6 md:flex"
                    >
                        {paths.map((path) => {
                            const isCurrent = url.startsWith(path.path);

                            return (
                                <Link
                                    key={path.path}
                                    href={path.path}
                                    aria-current={
                                        isCurrent ? 'page' : undefined
                                    }
                                    className={clsx(
                                        'focus-visible:outline-ring flex h-full items-center border-b-2 px-1 pt-0.5 text-sm font-medium focus-visible:outline-2 focus-visible:-outline-offset-2',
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
                    <div className="ml-auto hidden md:block">
                        <DropdownMenu>
                            <DropdownMenuTrigger
                                render={
                                    <Button
                                        variant="ghost"
                                        size="icon-lg"
                                        className="size-11 rounded-full"
                                        aria-label="Profile menu"
                                    >
                                        <CircleUser
                                            className="size-6"
                                            strokeWidth={1.5}
                                        />
                                    </Button>
                                }
                            />
                            <DropdownMenuContent align="end" className="w-56">
                                <DropdownMenuGroup className="my-1">
                                    <DropdownMenuItem
                                        inset
                                        className="cursor-pointer text-sm"
                                        render={<Link href="/profile" />}
                                    >
                                        <SettingsIcon />
                                        Profile
                                    </DropdownMenuItem>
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
                <MobileMenu paths={paths} currentUrl={url} />
            </div>
        </>
    );
};
