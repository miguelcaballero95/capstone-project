import { Application } from "@/types/event";
import { Head, setLayoutProps } from "@inertiajs/react";

type Props = {
    application: Application;
};

export default function ShowApplicationPage({ application }: Props) {
    setLayoutProps("applications", {
        isShowPage: true,
    });

    return (
        <>
            <Head title="Application Details" />
            <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                Message of interest
            </h2>
            <p className="mt-4">{application.message}</p>
        </>
    );
}
