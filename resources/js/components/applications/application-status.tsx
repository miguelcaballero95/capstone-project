import { ApplicationType } from '@/types/event';

const statusStyles: Record<
    ApplicationType['status'],
    { label: string; badge: string; dot: string }
> = {
    pending: {
        label: 'Pending',
        badge: 'bg-amber-50 text-amber-800 ring-amber-600/20',
        dot: 'bg-amber-500',
    },
    approved: {
        label: 'Approved',
        badge: 'bg-emerald-50 text-emerald-800 ring-emerald-600/20',
        dot: 'bg-emerald-500',
    },
    rejected: {
        label: 'Rejected',
        badge: 'bg-red-50 text-red-800 ring-red-600/20',
        dot: 'bg-red-500',
    },
};

type Props = {
    applicationStatus: ApplicationType['status'];
};
export const ApplicationStatus = ({ applicationStatus }: Props) => {
    const status = statusStyles[applicationStatus];
    return (
        <span
            className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ${status.badge}`}
        >
            <span
                aria-hidden="true"
                className={`size-1.5 rounded-full ${status.dot}`}
            />
            {status.label}
        </span>
    );
};
