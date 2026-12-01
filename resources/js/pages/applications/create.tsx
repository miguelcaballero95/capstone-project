import { EventType, Stand } from "@/types/event";

type Props = {
    stand: Stand & {
        event: EventType;
    };
};

export default function CreateApplicationPage({ stand }: Props) {
    return (
        <div>
            <p>Event: {stand.event.name}</p>
            <p>Start Date: {stand.event.start_date}</p>
            <p>
                Location: {stand.event.location} {stand.event.city}
            </p>
            <p>Category: {stand.event.category}</p>
            {stand.event.end_date && <p>End Date: {stand.event.end_date}</p>}
            {stand.event.image_path && (
                <p>
                    <img src={stand.event.image_path} alt="Featured" />
                </p>
            )}
            {stand.event.map_path && (
                <p>
                    <img src={stand.event.map_path} alt="Map" />
                </p>
            )}
            <p>Stand details</p>
            <p>Label: {stand.label}</p>
            <p>Size: {stand.size}</p>
            <p>Description: {stand.description}</p>
            <p>Application:</p>
            <form>
                <input type="hidden" name="stand_id" value={stand.id} />
                <textarea
                    name="message"
                    placeholder="Enter your message of interest"
                />
                <button type="submit">Apply</button>
            </form>
        </div>
    );
}
