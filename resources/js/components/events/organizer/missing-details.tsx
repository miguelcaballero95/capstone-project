import { EventDetails } from "@/types/event";
import { MissingDetail } from "./missing-detail";

type Props = {
    event: EventDetails;
};

export const MissingDetails = ({ event }: Props) => {
    return (
        <>
            {!event.name && <MissingDetail message="Event name is missing" />}
            {!event.description && (
                <MissingDetail message="Event description is missing" />
            )}
            {!event.dates && <MissingDetail message="Event date is missing" />}
            {!event.location && (
                <MissingDetail message="Event place is missing" />
            )}
            {!event.category && (
                <MissingDetail message="Event category is missing" />
            )}
        </>
    );
};
