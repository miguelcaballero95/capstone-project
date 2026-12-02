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

export const SiteHeader = () => {
    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === 'organizer';

    const paths = [
        {
            path: '/events',
            label: isOrganizer ? 'My Events' : 'Upcoming Events',
        },
        {
            path: '/applications',
            label: isOrganizer ? 'Applications' : 'My Applications',
        },
    ];

    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);

    return (
        <>
            <header className="flex items-center justify-between border-b border-slate-200 bg-white px-6 py-3 shadow-sm md:px-8">
                <img
                    src="/images/logo-landscape.png"
                    className="h-16 w-auto md:h-20"
                    alt="Logo"
                />
                <button
                    onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
                    className="md:hidden"
                >
                    <Menu
                        size={28}
                        onClick={() => setIsMobileMenuOpen(true)}
                        style={{ display: isMobileMenuOpen ? 'none' : 'block' }}
                    />
                    <X
                        size={28}
                        onClick={() => setIsMobileMenuOpen(false)}
                        style={{ display: isMobileMenuOpen ? 'block' : 'none' }}
                    />
                </button>
                <div className="hidden items-center gap-4 text-base font-semibold text-slate-600 md:flex md:gap-8">
                    {paths.map((path) => (
                        <Link
                            key={path.path}
                            href={path.path}
                            className="hover:text-primary rounded-lg px-3 py-2 transition-colors hover:bg-slate-100"
                        >
                            {path.label}
                        </Link>
                    ))}
                    <div className="relative">
                        <DropdownMenu>
                            <DropdownMenuTrigger
                                render={
                                    <Button
                                        variant="ghost"
                                        size="icon-lg"
                                        className="rounded-full"
                                    >
                                        <CircleUser className="size-7" />
                                    </Button>
                                }
                            />
                            <DropdownMenuContent align="end" className="w-56">
                                <DropdownMenuGroup className="my-1">
                                    <DropdownMenuItem
                                        inset
                                        className="cursor-pointer text-base"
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
                                    className="my-1 w-full cursor-pointer text-base"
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
                                    Sign Out
                                </DropdownMenuItem>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </div>
                </div>
            </header>
            <div
                className={clsx(`relative md:hidden`, {
                    hidden: !isMobileMenuOpen,
                })}
            >
                <MobileMenu paths={paths} />
            </div>
        </>
    );
};
