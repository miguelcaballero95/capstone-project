import type { LucideIcon } from "lucide-react";

type Props = {
    icon: LucideIcon;
    message: string;
};

export const MissingDetail = ({ icon: Icon, message }: Props) => {
    return (
        <li className="flex items-center gap-2 rounded-full border border-amber-200 bg-white px-3 py-1.5 text-sm font-medium text-amber-900">
            <Icon
                className="size-4 shrink-0 text-amber-600"
                aria-hidden="true"
            />
            {message}
        </li>
    );
};
