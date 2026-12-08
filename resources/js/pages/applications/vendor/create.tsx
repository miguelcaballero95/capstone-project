import { store } from "@/actions/App/Http/Controllers/ApplicationController";
import { buttonVariants } from "@/components/ui/button";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { EventType, Stand } from "@/types/event";
import { Form, Head, Link } from "@inertiajs/react";
import {
    ArrowLeft,
    CalendarDays,
    ImageOff,
    MapPin,
    Ruler,
    Send,
    Store,
    Tag,
} from "lucide-react";

type Props = {
    stand: Stand & {
        event: EventType;
    };
};

export default function CreateApplicationPage({ stand }: Props) {
    const { event } = stand;
    const place = [event.location, event.city].filter(Boolean).join(", ");

    return (
        <div className="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[380px_1fr] lg:items-start">
            <Head title="Create Application" />
            <aside className="space-y-6 lg:sticky lg:top-6">
                <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    {event.image_path ? (
                        <img
                            src={event.image_path}
                            alt={`${event.name} poster`}
                            className="mx-auto max-h-[60vh] w-full object-contain"
                        />
                    ) : (
                        <div className="flex aspect-3/4 flex-col items-center justify-center gap-3 bg-linear-to-br from-blue-100 via-indigo-50 to-slate-100 text-blue-700">
                            <ImageOff className="size-8" aria-hidden="true" />
                            <span className="text-sm font-semibold">
                                Event image coming soon
                            </span>
                        </div>
                    )}
                </div>

                <dl className="flex flex-col gap-3 text-slate-600 sm:flex-row sm:flex-wrap sm:gap-x-8 lg:flex-col">
                    <div className="flex items-center gap-2">
                        <dt className="sr-only">Date</dt>
                        <CalendarDays
                            className="size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <dd>
                            {event.start_date}
                            {event.end_date && ` – ${event.end_date}`}
                        </dd>
                    </div>
                    {place && (
                        <div className="flex items-center gap-2">
                            <dt className="sr-only">Location</dt>
                            <MapPin
                                className="size-4 shrink-0 text-blue-700"
                                aria-hidden="true"
                            />
                            <dd>{place}</dd>
                        </div>
                    )}
                    {event.category && (
                        <div className="flex items-center gap-2">
                            <dt className="sr-only">Category</dt>
                            <Tag
                                className="size-4 shrink-0 text-blue-700"
                                aria-hidden="true"
                            />
                            <dd>{event.category}</dd>
                        </div>
                    )}
                </dl>

                {event.map_path && (
                    <section className="space-y-3">
                        <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                            Venue map
                        </h2>
                        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
                            <img
                                src={event.map_path}
                                alt={`${event.name} map`}
                                className="w-full rounded-xl object-contain"
                            />
                        </div>
                    </section>
                )}
            </aside>

            <div className="space-y-6">
                <Link
                    href={`/events/${event.id}`}
                    className={
                        buttonVariants({ size: "sm", variant: "ghost" }) +
                        " text-primary"
                    }
                >
                    <ArrowLeft aria-hidden="true" />
                    Back to event
                </Link>

                <div className="space-y-2">
                    <p className="text-sm font-semibold text-blue-700">
                        {event.name}
                    </p>
                    <h1 className="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Apply for stand {stand.label}
                    </h1>
                </div>

                <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div className="flex items-start gap-3">
                        <div className="flex size-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                            <Store className="size-5" aria-hidden="true" />
                        </div>
                        <div className="min-w-0 flex-1">
                            <div className="flex items-start justify-between gap-3">
                                <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                                    {stand.label}
                                </h2>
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
                                <p className="mt-2 max-w-prose text-sm leading-6 text-slate-600">
                                    {stand.description}
                                </p>
                            )}
                        </div>
                    </div>
                </section>

                <section className="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                    <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                        Your application
                    </h2>
                    <p className="mt-1 text-sm text-slate-600">
                        Tell the organizer why this stand is a good fit for you.
                    </p>
                    <Form
                        action={store()}
                        method="post"
                        className="mt-5 space-y-5"
                    >
                        {({ errors, processing }) => (
                            <>
                                <input
                                    type="hidden"
                                    name="stand_id"
                                    value={stand.id}
                                />
                                <div className="space-y-2">
                                    <Label htmlFor="message">
                                        Message of interest
                                    </Label>
                                    <Textarea
                                        id="message"
                                        name="message"
                                        rows={6}
                                        required
                                        placeholder="Introduce yourself, what you'll showcase, and what you need from the stand."
                                        aria-invalid={!!errors.message}
                                        className="min-h-40 bg-white"
                                    />
                                    {errors.message && (
                                        <p className="text-destructive text-sm font-medium">
                                            {errors.message}
                                        </p>
                                    )}
                                </div>
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="btn-primary flex items-center justify-center gap-2 sm:w-auto sm:px-6"
                                >
                                    <Send
                                        className="size-4"
                                        aria-hidden="true"
                                    />
                                    Send application
                                </button>
                            </>
                        )}
                    </Form>
                </section>
            </div>
        </div>
    );
}
