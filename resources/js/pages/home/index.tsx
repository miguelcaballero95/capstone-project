import { Audiences } from '@/components/home/audiences';
import { Hero } from '@/components/home/hero';
import { HowItWorks } from '@/components/home/how-it-works';
import { Markets, type Option } from '@/components/home/markets';
import { buttonVariants } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/react';

interface Props {
    categories: Option[];
    cities: Option[];
}

export default function HomePage({ categories, cities }: Props) {
    const {
        auth: { user },
    } = usePage().props;

    return (
        <div className="dark bg-background text-foreground min-h-screen overflow-x-clip">
            <header className="container flex min-h-16 flex-wrap items-center justify-between gap-y-2 py-2">
                <Link
                    href="/"
                    aria-label="StallSpot home"
                    className="flex h-12 shrink-0 items-center"
                >
                    <img
                        src="/images/logo-landscape-white.png"
                        alt=""
                        className="-my-8 -mr-8 -ml-4 h-auto w-32 min-[400px]:mr-0 min-[400px]:-ml-5 min-[400px]:w-40 md:-ml-7 md:w-52"
                    />
                </Link>
                <div className="ml-auto flex items-center gap-2.5 min-[400px]:gap-5">
                    <Link
                        href="/events"
                        className="hover:text-primary text-sm font-medium whitespace-nowrap underline-offset-4 hover:underline"
                        data-test="header-events-link"
                    >
                        Events
                    </Link>
                    {user?.role === 'organizer' && (
                        <Link
                            href="/dashboard"
                            className="hover:text-primary text-sm font-medium whitespace-nowrap underline-offset-4 hover:underline"
                            data-test="header-dashboard-link"
                        >
                            Dashboard
                        </Link>
                    )}
                    {!user && (
                        <>
                            <Link
                                href="/login"
                                className="hover:text-primary text-sm font-medium whitespace-nowrap underline-offset-4 hover:underline"
                                data-test="header-login-link"
                            >
                                Log in
                            </Link>
                            <Link
                                href="/register"
                                className={cn(
                                    buttonVariants({ size: 'lg' }),
                                    'h-10 px-3 text-sm min-[400px]:px-4',
                                )}
                                data-test="header-register-link"
                            >
                                Create account
                            </Link>
                        </>
                    )}
                </div>
            </header>
            <main>
                <Hero showRegister={!user} />
                <HowItWorks />
                <Audiences />
                <Markets
                    categories={categories}
                    cities={cities}
                    showRegister={!user}
                />
            </main>
            <footer className="container">
                <div className="border-border flex flex-wrap items-center justify-between gap-4 border-t py-6">
                    <div className="flex flex-wrap items-center gap-x-6 gap-y-2">
                        <Link href="/" aria-label="StallSpot home">
                            <img
                                src="/images/logo-landscape-white.png"
                                alt=""
                                className="-my-6 -ml-5 h-auto w-40"
                            />
                        </Link>
                        <p className="font-heading font-semibold">
                            Find your spot. Fill your fair.
                        </p>
                    </div>
                    <p className="text-muted-foreground text-sm">
                        © {new Date().getFullYear()} StallSpot
                    </p>
                </div>
            </footer>
        </div>
    );
}
