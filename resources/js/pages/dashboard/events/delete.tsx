import {
    destroy,
    edit,
    show,
} from '@/actions/App/Http/Controllers/Dashboard/DashboardEventController';
import { Button, buttonVariants } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Form, Head, Link } from '@inertiajs/react';
import { ArrowLeft, Trash, TriangleAlert } from 'lucide-react';
import { useState } from 'react';

type Props = {
    event: {
        id: number;
        name: string;
        is_past: boolean;
        has_images: boolean;
        stands_count: number;
        applications_count: number;
        approved: {
            id: number;
            vendor_id: number;
            business_name: string | null;
            email: string;
            stand_label: string;
        }[];
    };
};

const plural = (count: number, word: string) =>
    `${count} ${word}${count === 1 ? '' : 's'}`;

export default function DashboardEventDeletePage({ event }: Props) {
    const [typedName, setTypedName] = useState('');

    const vendorCount = new Set(event.approved.map((item) => item.vendor_id))
        .size;
    const needsName = vendorCount > 0;
    const isConfirmed = !needsName || typedName.trim() === event.name.trim();
    const cancelHref = event.is_past ? show(event.id) : edit(event.id);

    const deleted = [
        plural(event.stands_count, 'stand'),
        plural(event.applications_count, 'application'),
        ...(event.has_images ? ['the event images'] : []),
    ];

    return (
        <div className="mx-auto max-w-300">
            <Head title="Delete event" />
            <div className="max-w-2xl space-y-6">
                <header>
                    <Link
                        href={show(event.id)}
                        className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center gap-1.5 text-sm font-medium underline-offset-4 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 md:min-h-9"
                    >
                        <ArrowLeft className="size-4" aria-hidden="true" />
                        Back to event
                    </Link>
                    <h1 className="text-3xl leading-tight font-bold wrap-break-word md:text-[2.5rem]">
                        Delete {event.name}?
                    </h1>
                </header>

                {needsName && (
                    <section
                        aria-labelledby="approved-vendors-title"
                        className="bg-warning-surface rounded-lg border p-5"
                    >
                        <h2
                            id="approved-vendors-title"
                            className="font-heading flex items-center gap-2 text-xl font-semibold"
                        >
                            <TriangleAlert
                                className="text-warning size-5 shrink-0"
                                strokeWidth={1.5}
                                aria-hidden="true"
                            />
                            {plural(vendorCount, 'approved vendor')} will lose
                            their stand.
                        </h2>
                        <ul className="mt-3 divide-y text-sm">
                            {event.approved.map((item) => (
                                <li
                                    key={item.id}
                                    className="flex flex-wrap items-center gap-x-4 py-2"
                                >
                                    <span className="font-semibold">
                                        {item.stand_label}
                                    </span>
                                    {item.business_name && (
                                        <span>{item.business_name}</span>
                                    )}
                                    <a
                                        href={`mailto:${item.email}`}
                                        className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center break-all underline underline-offset-4 focus-visible:outline-2 md:min-h-9"
                                    >
                                        {item.email}
                                    </a>
                                </li>
                            ))}
                        </ul>
                        <p className="mt-3 text-sm">
                            They won't be notified. Contact them before you
                            delete.
                        </p>
                    </section>
                )}

                <div className="space-y-2 tabular-nums">
                    <p>
                        This also deletes{' '}
                        {new Intl.ListFormat('en-CA').format(deleted)}.
                    </p>
                    {!needsName && event.applications_count > 0 && (
                        <p>Vendors who applied won't be notified.</p>
                    )}
                    <p className="font-semibold">This can't be undone.</p>
                </div>

                <Form {...destroy.form(event.id)} className="space-y-4">
                    {({ processing }) => (
                        <>
                            {needsName && (
                                <div className="space-y-2">
                                    <Label htmlFor="confirm-name">
                                        Type “{event.name}” to confirm
                                    </Label>
                                    <Input
                                        id="confirm-name"
                                        value={typedName}
                                        onChange={(e) =>
                                            setTypedName(e.target.value)
                                        }
                                        autoComplete="off"
                                        className="h-11 rounded-md"
                                        data-test="confirm-event-name"
                                    />
                                </div>
                            )}
                            <div className="flex flex-col-reverse gap-3 sm:flex-row">
                                <Link
                                    href={cancelHref}
                                    className={buttonVariants({
                                        variant: 'outline',
                                        className: 'h-11 px-4',
                                    })}
                                    data-test="cancel-event-button"
                                >
                                    Cancel
                                </Link>
                                <Button
                                    type="submit"
                                    disabled={!isConfirmed || processing}
                                    className="bg-destructive text-background hover:bg-destructive/90 h-11 px-4 sm:order-first"
                                    data-test="delete-event-button"
                                >
                                    <Trash aria-hidden="true" />
                                    Delete event
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </div>
    );
}
