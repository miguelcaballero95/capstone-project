type Props = {
    event: {
        id: number;
        name: string;
        description?: string;
        start_date: string;
        end_date?: string;
        location?: string;
        image_path?: string;
    };
    isOrganizer: boolean;
}

export const EventCard = ({ event, isOrganizer }: Props) => {
    return (
        <article className="overflow-hidden rounded-xl bg-white shadow-md">
            <div className="flex h-48 items-center justify-center bg-blue-100 text-5xl text-blue-700">
                ✦
            </div>
            <div className="p-6">
                <h2 className="mb-2 text-xl font-bold">
                    Hamilton Summer Festival
                </h2>
                <div className="flex flex-col gap-2 text-sm text-slate-600">
                    <div className="flex items-center gap-2">
                        <span aria-hidden="true">◷</span>
                        <span>July 15 - 18, 2024</span>
                    </div>
                    <div className="flex items-center gap-2">
                        <span aria-hidden="true">⌖</span>
                        <span>Bayfront Park, Hamilton</span>
                    </div>
                </div>
                <div className="mt-6 flex justify-end border-t border-slate-200 pt-6">
                    <button
                        type="button"
                        className="text-sm font-bold text-blue-700 hover:text-blue-800"
                    >
                        Manage
                    </button>
                </div>
            </div>
        </article>
    )
}