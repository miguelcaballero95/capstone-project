import { buttonVariants } from '@/components/ui/button';
import { create } from '@/routes/dashboard/events';
import { Link } from '@inertiajs/react';

export const EmptyEvents = () => {
    return (
        <div className="bg-card rounded-lg border p-6 md:p-8">
            <p className="font-heading text-xl font-semibold">
                You haven&apos;t listed an event yet.
            </p>
            <Link
                href={create()}
                className={buttonVariants({ className: 'mt-6' })}
            >
                Create event
            </Link>
        </div>
    );
};
