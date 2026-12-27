import { index } from '@/routes/dashboard/applications';
import type { Application } from '@/types/event';
import { Link } from '@inertiajs/react';
import clsx from 'clsx';

type Props = {
    status: Application['status'] | null;
    standId?: number;
};

const options = [
    { value: null, label: 'All' },
    { value: 'pending', label: 'Pending' },
    { value: 'approved', label: 'Approved' },
    { value: 'rejected', label: 'Rejected' },
] as const;

export const StatusFilter = ({ status, standId }: Props) => {
    return (
        <nav aria-label="Filter by status" className="flex border-b">
            {options.map((option) => {
                const isCurrent = option.value === status;

                return (
                    <Link
                        key={option.label}
                        href={index({
                            query: { status: option.value, stand: standId },
                        })}
                        aria-current={isCurrent ? 'page' : undefined}
                        data-test={`status-filter-${option.value ?? 'all'}`}
                        className={clsx(
                            'focus-visible:outline-ring -mb-px flex min-h-11 items-center border-b-2 px-3 text-sm font-medium focus-visible:outline-2 focus-visible:-outline-offset-2',
                            isCurrent
                                ? 'border-primary text-foreground'
                                : 'text-muted-foreground hover:text-foreground border-transparent',
                        )}
                    >
                        {option.label}
                    </Link>
                );
            })}
        </nav>
    );
};
