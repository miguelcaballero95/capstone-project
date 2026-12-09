import { Application } from "@/types/event";
import { Head } from "@inertiajs/react";

type Props = {
    application: Application;
};

export default function ShowApplicationPage({ application }: Props) {
    return (
        <>
            <Head title="Application Details" />
            <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                Message of interest
            </h2>
            <p className="mt-1 text-sm text-slate-600">{application.message}</p>
        </>
    );
}
