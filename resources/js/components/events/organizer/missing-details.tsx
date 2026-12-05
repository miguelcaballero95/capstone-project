import type { EventDetails } from "@/types/event";
import {
    CalendarDays,
    FileText,
    Image,
    MapPin,
    Store,
    Tag,
    TriangleAlert,
    Type,
    type LucideIcon,
} from "lucide-react";

type Props = {
    event: EventDetails;
};

type Missing = { icon: LucideIcon; message: string };

export const MissingDetails = ({ event }: Props) => {
    const missing: Missing[] = [
        !event.name && { icon: Type, message: "Name" },
        !event.description && { icon: FileText, message: "Description" },
        !event.dates && { icon: CalendarDays, message: "Dates" },
        !event.location && { icon: MapPin, message: "Location" },
        !event.category && { icon: Tag, message: "Category" },
        !event.map_path && { icon: Image, message: "Venue map" },
        !event.stands?.length && { icon: Store, message: "Stands" },
    ].filter((item): item is Missing => item !== false);

    if (missing.length === 0) return null;

    return (
        <section
            aria-labelledby="missing-details-title"
            className="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm"
        >
            <div className="flex items-center gap-3">
                <div className="flex size-9 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                    <TriangleAlert className="size-5" aria-hidden="true" />
                </div>
                <div>
                    <h2
                        id="missing-details-title"
                        className="font-extrabold tracking-tight text-slate-950"
                    >
                        Finish setting up your event
                    </h2>
                </div>
            </div>
            <ul className="mt-4 list-disc">
                {missing.map((item, index) => (
                    <li key={index}>{item.message} is missing.</li>
                ))}
            </ul>
        </section>
    );
};
