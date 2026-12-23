import { buttonVariants } from '@/components/ui/button';
import { index } from '@/routes/dashboard/events';
import { create } from '@/routes/events';
import type { EventPeriod } from '@/types/event';
import { Link } from '@inertiajs/react';

type Props = {
    title: string;
    period: EventPeriod;
    hasPastEvents: boolean;
};

export const EventsHeader = ({ title, period, hasPastEvents }: Props) => {
    const isPast = period === 'past';

    return (
        <div className="flex flex-wrap items-end justify-between gap-4">
            <h1 className="text-3xl leading-tight font-bold md:text-[2.5rem]">
                {title}
            </h1>
            <div className="flex items-center gap-2">
                {(isPast || hasPastEvents) && (
                    <Link
                        href={
                            isPast
                                ? index()
                                : index({ query: { period: 'past' } })
                        }
                        data-test="events-period-link"
                        className={buttonVariants({
                            variant: 'link',
                            className: 'h-11 md:h-9',
                        })}
                    >
                        {isPast ? 'Upcoming events' : 'Past events'}
                    </Link>
                )}
                <Link
                    href={create()}
                    className={buttonVariants({
                        className: 'h-11 px-4 md:h-9',
                    })}
                >
                    Create event
                </Link>
            </div>
        </div>
    );
};
