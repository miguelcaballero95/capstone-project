import { buttonVariants } from '@/components/ui/button';
import { Link } from '@inertiajs/react';

export const GuestStandsNotice = () => {
    return (
        <section
            data-test="guest-stands-notice"
            className="border-border bg-card space-y-4 rounded-lg border p-6"
        >
            <h2 className="text-xl font-semibold">Stands</h2>
            <p className="text-muted-foreground">
                Log in or create an account to see the stands and apply.
            </p>
            <div className="flex flex-wrap items-center gap-4">
                <Link
                    href="/register"
                    className={buttonVariants({ size: 'lg' })}
                    data-test="guest-register-link"
                >
                    Create account
                </Link>
                <Link
                    href="/login"
                    className="text-primary text-sm font-medium underline-offset-4 hover:underline"
                    data-test="guest-login-link"
                >
                    Log in
                </Link>
            </div>
        </section>
    );
};
