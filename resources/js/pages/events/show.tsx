import { EventType } from "@/types/event";

type Props = {
    event: EventType;
};

export default function EventShowPage({ event }: Props) {
    console.log(event);
    return (
        <div className="mx-auto max-w-7xl space-y-8">
            <h1 className="text-2xl font-bold tracking-tight">Event Details</h1>
            <p className="text-sm text-slate-500">
                This page is under construction. Please check back later for
                more information about this event.
            </p>
        </div>
    );
}
