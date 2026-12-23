import { CalendarDays } from 'lucide-react';

export const EmptyEvents = () => {
    return (
        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div className="flex min-h-96 flex-col items-center justify-center px-6 py-12 text-center">
                <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-8 ring-blue-50/50">
                    <CalendarDays className="size-7" aria-hidden="true" />
                </div>

                <p className="mt-6 text-xs font-bold tracking-widest text-blue-700 uppercase">
                    Upcoming events
                </p>
                <h2 className="mt-2 text-2xl font-extrabold tracking-tight text-slate-950 md:text-3xl">
                    No events yet
                </h2>
                <p className="mt-3 max-w-md text-sm leading-6 text-slate-600 md:text-base">
                    There are no upcoming events at the moment. Check back soon
                    for new markets and festivals.
                </p>
            </div>
        </div>
    );
};
