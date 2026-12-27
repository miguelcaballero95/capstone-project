import { buttonVariants } from '@/components/ui/button';
import { index } from '@/routes/dashboard/applications';
import type { Application } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    status: Application['status'] | null;
    hasStandFilter: boolean;
};

export const EmptyApplications = ({ status, hasStandFilter }: Props) => {
    const isFiltered = status !== null || hasStandFilter;

    const message = () => {
        if (status) {
            return `No ${status} applications.`;
        }

        return hasStandFilter
            ? 'No applications for this stand.'
            : 'No applications yet. They appear here when vendors apply for your stands.';
    };

    return (
        <div className="bg-card rounded-lg border p-6 md:p-8">
            <p className="font-heading max-w-prose text-xl font-semibold">
                {message()}
            </p>
            {isFiltered && (
                <Link
                    href={index()}
                    className={buttonVariants({
                        className: 'mt-6 h-11 px-4 md:h-9',
                    })}
                >
                    Show all
                </Link>
            )}
        </div>
    );
};
