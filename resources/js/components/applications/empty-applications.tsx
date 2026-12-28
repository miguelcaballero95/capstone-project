import { buttonVariants } from '@/components/ui/button';
import { index as applicationsIndex } from '@/routes/applications';
import { index as eventsIndex } from '@/routes/events';
import type { Application } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    status: Application['status'] | null;
};

export const EmptyApplications = ({ status }: Props) => {
    return (
        <div className="bg-card rounded-lg border p-6 md:p-8">
            <p className="font-heading text-xl font-semibold">
                {status
                    ? `No ${status} applications.`
                    : "You haven't applied for a stand yet."}
            </p>
            <Link
                href={status ? applicationsIndex() : eventsIndex()}
                data-test={status ? 'show-all-button' : 'browse-events-button'}
                className={buttonVariants({
                    className: 'mt-6 h-11 px-4 md:h-9',
                })}
            >
                {status ? 'Show all' : 'Browse events'}
            </Link>
        </div>
    );
};
