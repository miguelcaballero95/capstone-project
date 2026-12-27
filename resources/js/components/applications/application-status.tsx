import { Application } from '@/types/event';

const statusStyles: Record<
    Application['status'],
    { label: string; className: string }
> = {
    pending: {
        label: 'Pending',
        className: 'bg-warning-surface text-warning',
    },
    approved: {
        label: 'Approved',
        className: 'bg-success-surface text-success',
    },
    rejected: {
        label: 'Rejected',
        className: 'bg-destructive/10 text-destructive',
    },
};

type Props = {
    applicationStatus: Application['status'];
};
export const ApplicationStatus = ({ applicationStatus }: Props) => {
    const status = statusStyles[applicationStatus];
    return (
        <span
            className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ${status.className}`}
        >
            <span
                aria-hidden="true"
                className="size-1.5 rounded-full bg-current"
            />
            {status.label}
        </span>
    );
};
