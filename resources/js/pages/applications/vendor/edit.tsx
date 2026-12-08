import { ApplicationFormLayout } from "@/components/applications/application-form-layout";
import { User } from "@/types";
import { EventDetails, Stand } from "@/types/event";
import { Head } from "@inertiajs/react";

type Props = {
    stand: Stand;
    event: EventDetails;
    organizer: User;
};
export default function EditApplicationPage({
    stand,
    event,
    organizer,
}: Props) {
    console.log("stand", stand);
    console.log("event", event);
    console.log("organizer", organizer);
    return (
        <>
            <Head title="Edit Application" />
            <ApplicationFormLayout
                stand={{ ...stand, event }}
            ></ApplicationFormLayout>
        </>
    );
}
