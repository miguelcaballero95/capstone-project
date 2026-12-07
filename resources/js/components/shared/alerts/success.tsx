import { usePage } from "@inertiajs/react";
import { CircleCheck } from "lucide-react";

export const SuccessAlert = () => {
    const { flash } = usePage();

    if (!flash.success) {
        return null;
    }

    return (
        <div
            role="status"
            className="mt-4 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 shadow-sm"
        >
            <CircleCheck size={18} className="shrink-0 text-green-600" />
            <p>{flash.success}</p>
        </div>
    );
};
