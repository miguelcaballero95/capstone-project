import { useAppearance } from '@/hooks/use-appearance';
import { index as applicationsIndex } from '@/routes/dashboard/applications';
import { index as eventsIndex } from '@/routes/dashboard/events';
import { edit as editProfile } from '@/routes/dashboard/profile';
import { Switch } from '@base-ui/react/switch';
import { Link, usePage } from '@inertiajs/react';
import clsx from 'clsx';
import {
    CalendarDays,
    CircleUser,
    Inbox,
    LayoutDashboard,
    LogOut,
    Menu,
    Moon,
    X,
} from 'lucide-react';
import { PropsWithChildren, useState, useSyncExternalStore } from 'react';

const links = [
    { href: '/dashboard', label: 'Dashboard', Icon: LayoutDashboard },
    { href: eventsIndex.url(), label: 'Events', Icon: CalendarDays },
    { href: applicationsIndex.url(), label: 'Applications', Icon: Inbox },
];

const itemClass =
    'flex min-h-11 w-full cursor-pointer items-center gap-3 rounded-md border-l-2 px-3 text-base font-medium focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-sidebar-ring';

const idleClass =
    'border-transparent text-muted-foreground hover:bg-sidebar-accent hover:text-sidebar-foreground';

const currentClass =
    'border-sidebar-primary bg-sidebar-accent text-sidebar-accent-foreground';

// The theme in effect is the `dark` class on <html>, which also covers "system".
const subscribeToTheme = (onChange: () => void) => {
    const observer = new MutationObserver(onChange);

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class'],
    });

    return () => observer.disconnect();
};

const isDarkTheme = () => document.documentElement.classList.contains('dark');

const Logo = () => (
    <Link
        href="/dashboard"
        aria-label="StallSpot home"
        className="focus-visible:outline-sidebar-ring inline-block rounded-md focus-visible:outline-2 focus-visible:outline-offset-4"
    >
        <img
            src="/images/logo-landscape.png"
            className="-my-8 -ml-5 h-auto w-44 dark:hidden"
            alt=""
        />
        <img
            src="/images/logo-landscape-white.png"
            className="-my-8 -ml-5 hidden h-auto w-44 dark:block"
            alt=""
        />
    </Link>
);

export default function DashboardLayout({ children }: PropsWithChildren) {
    const { url } = usePage();
    const [isMenuOpen, setIsMenuOpen] = useState(false);
    const { updateAppearance } = useAppearance();
    const isDark = useSyncExternalStore(subscribeToTheme, isDarkTheme);

    const currentPath = url.split('?')[0];
    const profileUrl = editProfile.url();
    const closeMenu = () => setIsMenuOpen(false);

    return (
        <div className="bg-background text-foreground min-h-screen lg:flex">
            <header className="border-sidebar-border bg-sidebar flex h-16 items-center justify-between border-b px-6 lg:hidden">
                <Logo />
                <button
                    type="button"
                    onClick={() => setIsMenuOpen(!isMenuOpen)}
                    aria-label={isMenuOpen ? 'Close menu' : 'Open menu'}
                    aria-expanded={isMenuOpen}
                    aria-controls="dashboard-menu"
                    data-test="dashboard-menu-toggle"
                    className="focus-visible:outline-sidebar-ring -mr-2 flex size-11 cursor-pointer items-center justify-center rounded-md focus-visible:outline-2 focus-visible:outline-offset-2"
                >
                    {isMenuOpen ? (
                        <X size={24} strokeWidth={1.5} />
                    ) : (
                        <Menu size={24} strokeWidth={1.5} />
                    )}
                </button>
            </header>

            <aside
                id="dashboard-menu"
                className={clsx(
                    'border-sidebar-border bg-sidebar text-sidebar-foreground flex-col border-b p-4 lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-64 lg:shrink-0 lg:overflow-y-auto lg:border-r lg:border-b-0',
                    isMenuOpen ? 'flex' : 'hidden',
                )}
            >
                <div className="hidden px-3 pt-2 pb-8 lg:block">
                    <Logo />
                </div>
                <nav aria-label="Dashboard" className="flex flex-col gap-1">
                    {links.map(({ href, label, Icon }) => {
                        const isCurrent =
                            href === '/dashboard'
                                ? currentPath === href
                                : currentPath.startsWith(href);

                        return (
                            <Link
                                key={href}
                                href={href}
                                onClick={closeMenu}
                                aria-current={isCurrent ? 'page' : undefined}
                                className={clsx(
                                    itemClass,
                                    isCurrent ? currentClass : idleClass,
                                )}
                            >
                                <Icon className="size-5" strokeWidth={1.5} />
                                {label}
                            </Link>
                        );
                    })}
                </nav>

                <div className="border-sidebar-border mt-4 flex flex-col gap-1 border-t pt-4 lg:mt-auto">
                    <Link
                        href={profileUrl}
                        onClick={closeMenu}
                        aria-current={
                            currentPath === profileUrl ? 'page' : undefined
                        }
                        className={clsx(
                            itemClass,
                            currentPath === profileUrl
                                ? currentClass
                                : idleClass,
                        )}
                    >
                        <CircleUser className="size-5" strokeWidth={1.5} />
                        Profile
                    </Link>
                    <label className={clsx(itemClass, idleClass)}>
                        <Moon className="size-5" strokeWidth={1.5} />
                        Dark mode
                        <Switch.Root
                            checked={isDark}
                            onCheckedChange={(checked) =>
                                updateAppearance(checked ? 'dark' : 'light')
                            }
                            data-test="dashboard-theme-switch"
                            className="border-input bg-muted focus-visible:outline-sidebar-ring data-checked:border-sidebar-primary data-checked:bg-sidebar-primary ml-auto flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full border px-0.5 transition-colors focus-visible:outline-2 focus-visible:outline-offset-2"
                        >
                            <Switch.Thumb className="bg-muted-foreground data-checked:bg-sidebar-primary-foreground size-4.5 rounded-full transition-transform data-checked:translate-x-5" />
                        </Switch.Root>
                    </label>
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        className={clsx(
                            itemClass,
                            'text-destructive hover:bg-sidebar-accent border-transparent',
                        )}
                    >
                        <LogOut className="size-5" strokeWidth={1.5} />
                        Log out
                    </Link>
                </div>
            </aside>

            <main className="min-w-0 flex-1 px-6 py-8 md:px-8 md:py-12">
                <div>{children}</div>
            </main>
        </div>
    );
}
