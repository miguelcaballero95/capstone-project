import { EventType } from "@/types/event";

type Props = {
    event: EventType;
};

export default function EventShowPage({ event }: Props) {
    console.log(event);
    return (
        <div className="mx-auto max-w-7xl">
            <h1 className="text-2xl font-bold tracking-tight">Event Details</h1>
            <p>Event name: {event.name}</p>
            <p>Description: {event.description}</p>

            <img src={event.image_path} alt={event.name} />
            {event.map_path && (
                <img src={event.map_path} alt={`${event.name} Map`} />
            )}
            <p>Start date: {event.start_date}</p>
            {event.end_date && <p>End date: {event.end_date}</p>}
            <p>Category: {event.category}</p>
            <p>Stands: {event.stands?.length}</p>
            {event.stands && event.stands.length > 0 && (
                <div>
                    <p>Stands:</p>
                    <ul>
                        {event.stands?.map((stand) => (
                            <li key={stand.id}>
                                <p>{stand.label}</p>
                                <p>{stand.size}</p>
                                <p>{stand.description}</p>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
        </div>
    );
}
