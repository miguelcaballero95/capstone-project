import { buttonVariants } from '@/components/ui/button';
import { index } from '@/routes/events';
import { Link } from '@inertiajs/react';

type Props = {
    isFiltered: boolean;
};

export const EmptyEvents = ({ isFiltered }: Props) => {
    return (
        <div className="bg-card rounded-lg border p-6 md:p-8">
            <p className="font-heading text-xl font-semibold">
                {isFiltered
                    ? 'No upcoming events match these filters.'
                    : 'There are no upcoming events right now.'}
            </p>
            {isFiltered && (
                <Link
                    href={index()}
                    className={buttonVariants({ className: 'mt-6' })}
                >
                    Clear filters
                </Link>
            )}
        </div>
    );
};
