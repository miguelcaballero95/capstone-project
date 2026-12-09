import { Application, EventDetails, Stand } from "@/types/event";
import { Head } from "@inertiajs/react";

type Props = {
    application: Application;
    stand: Stand;
    event: EventDetails;
};

export default function ShowApplicationPage({
    application,
    stand,
    event,
}: Props) {
    return (
        <>
            <Head title="Application Details" />
            <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                Your application
            </h2>
            <p className="mt-1 text-sm text-slate-600">
                Tell the organizer why this stand is a good fit for you.
            </p>
        </>
    );
}
