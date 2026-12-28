import { Stand } from '@/types/event';
import { CircleCheck, Ruler, Store } from 'lucide-react';
import { buttonVariants } from '../ui/button';

type Props = {
    stands: Stand[];
    canApply: boolean;
};

export const StandsGrid = ({ stands, canApply }: Props) => {
    return (
        <section className="space-y-4">
            <div className="flex items-center gap-3">
                <div className="flex size-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <Store className="size-5" aria-hidden="true" />
                </div>
                <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                    Stands ({stands.length})
                </h2>
            </div>
            {stands.length === 0 ? (
                <p className="text-sm text-slate-600">
                    No stands have been added to this event yet.
                </p>
            ) : (
                <ul className="grid gap-4 sm:grid-cols-2">
                    {stands.map((stand) => (
                        <li
                            key={stand.id}
                            className="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                        >
                            <div className="flex items-start justify-between gap-3">
                                <h3 className="font-bold text-slate-950">
                                    {stand.label}
                                </h3>
                                {stand.size && (
                                    <span className="flex shrink-0 items-center gap-1 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                        <Ruler
                                            className="size-3"
                                            aria-hidden="true"
                                        />
                                        {stand.size}
                                    </span>
                                )}
                            </div>
                            {stand.description && (
                                <p className="mt-2 text-sm leading-6 text-slate-600">
                                    {stand.description}
                                </p>
                            )}
                            {stand.applications.approved > 0 && (
                                <div className="mt-4 flex items-start gap-3 rounded-xl bg-emerald-50 p-3 ring-1 ring-emerald-200 ring-inset">
                                    <CircleCheck
                                        className="mt-0.5 size-5 shrink-0 text-emerald-700"
                                        aria-hidden="true"
                                    />
                                    <div>
                                        <p className="text-sm font-bold text-emerald-900">
                                            Stand occupied
                                        </p>
                                        <p className="text-sm text-emerald-800">
                                            This stand has been taken and is no
                                            longer available.
                                        </p>
                                    </div>
                                </div>
                            )}
                            {canApply && stand.applications.approved === 0 && (
                                <div className="mt-4 flex flex-col gap-2 border-t border-slate-100 pt-4">
                                    <p className="text-sm text-slate-600">
                                        Interested in this stand? Send your
                                        application.
                                    </p>
                                    <a
                                        href={`/applications/create?stand_id=${stand.id}`}
                                        className={buttonVariants({
                                            size: 'sm',
                                        })}
                                    >
                                        Apply for this stand
                                    </a>
                                </div>
                            )}
                        </li>
                    ))}
                </ul>
            )}
        </section>
    );
};
