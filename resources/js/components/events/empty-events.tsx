import { Link } from '@inertiajs/react';
import { buttonVariants } from '@/components/ui/button';
import { create } from '@/routes/events';
import { ArrowRight, CalendarDays } from 'lucide-react';

type Props = {
    isOrganizer: boolean;
};

export const EmptyEvents = ({ isOrganizer }: Props) => {
    if (isOrganizer) {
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
    }

    return (
        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div className="flex min-h-96 flex-col items-center justify-center px-6 py-12 text-center">
                <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-8 ring-blue-50/50">
                    <CalendarDays className="size-7" aria-hidden="true" />
                </div>

                <p className="mt-6 text-xs font-bold tracking-widest text-blue-700 uppercase">
                    {isOrganizer ? 'Ready to get started' : 'Upcoming events'}
                </p>
                <h2 className="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 md:text-3xl">
                    {isOrganizer ? 'Create your first event' : 'No events yet'}
                </h2>
                <p className="mt-3 max-w-md text-sm leading-6 text-slate-600 md:text-base">
                    {isOrganizer
                        ? 'Bring vendors and visitors together. Set up your event, add stands, and start receiving applications.'
                        : 'There are no upcoming events at the moment. Check back soon for new markets and festivals.'}
                </p>

                {isOrganizer && (
                    <Link
                        href="/events/create"
                        className="bg-primary text-primary-foreground mt-7 inline-flex items-center justify-center gap-2.5 rounded-xl px-5 py-3 text-sm font-bold shadow-lg transition hover:-translate-y-0.5"
                    >
                        Create a new event
                        <ArrowRight className="size-4" aria-hidden="true" />
                    </Link>
                )}
            </div>
        </div>
    );
};
