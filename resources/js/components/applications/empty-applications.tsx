import { index } from '@/actions/App/Http/Controllers/EventController';
import { Link } from '@inertiajs/react';
import { ArrowRightIcon, FileTextIcon } from 'lucide-react';

type Props = {
    isOrganizer: boolean;
};

export const EmptyApplications = ({ isOrganizer }: Props) => {
    return (
        <section className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div className="flex min-h-96 flex-col items-center justify-center px-6 py-12 text-center">
                <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-700 ring-8 ring-blue-50/50">
                    <FileTextIcon className="size-7" aria-hidden="true" />
                </div>
                <h2 className="mt-6 text-2xl font-extrabold tracking-tight text-slate-950">
                    Applications not found, come back later or select a
                    different filter
                </h2>
                <Link
                    href={index()}
                    data-testid="browse-events-button"
                    className="bg-primary text-primary-foreground mt-7 inline-flex items-center justify-center gap-2.5 rounded-xl px-5 py-3 text-sm font-bold shadow-lg transition hover:-translate-y-0.5"
                >
                    {isOrganizer ? 'Manage events' : 'Browse events'}
                    <ArrowRightIcon className="size-4" aria-hidden="true" />
                </Link>
            </div>
        </section>
    );
};
