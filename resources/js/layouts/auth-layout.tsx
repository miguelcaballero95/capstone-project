import { AuthRail } from '@/components/auth/auth-rail';
import { Link } from '@inertiajs/react';
import { PropsWithChildren } from 'react';

export default function AuthLayout({ children }: PropsWithChildren) {
    return (
        <div className="dark bg-background text-foreground relative min-h-screen overflow-x-clip">
            <div className="relative z-10 container flex min-h-screen flex-col py-6">
                <Link
                    href="/"
                    aria-label="StallSpot home"
                    className="shrink-0 self-start"
                >
                    <img
                        src="/images/logo-landscape-white.png"
                        alt=""
                        className="-my-8 -ml-4 h-auto w-32 min-[400px]:-ml-5 min-[400px]:w-40 md:-ml-7 md:w-52"
                    />
                </Link>
                <main className="flex flex-1 items-center py-10">
                    <div className="w-full max-w-150">{children}</div>
                </main>
            </div>
            <AuthRail />
        </div>
    );
}
