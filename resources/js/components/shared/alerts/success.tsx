import { usePage } from '@inertiajs/react';
import { CircleCheck, X } from 'lucide-react';
import { useState } from 'react';

export const SuccessAlert = () => {
    const { flash } = usePage();
    const [dismissedMessage, setDismissedMessage] = useState<string>();

    if (!flash.success || flash.success === dismissedMessage) {
        return null;
    }

    return (
        <div
            role="status"
            className="border-success bg-success-surface text-foreground flex items-center gap-3 rounded-md border-l-[3px] py-2 pr-2 pl-4 text-sm"
        >
            <CircleCheck
                className="text-success size-5 shrink-0"
                strokeWidth={1.5}
                aria-hidden="true"
            />
            <p className="flex-1">{flash.success}</p>
            <button
                type="button"
                onClick={() => setDismissedMessage(flash.success)}
                aria-label="Dismiss message"
                className="text-muted-foreground hover:text-foreground focus-visible:outline-ring flex size-11 shrink-0 cursor-pointer items-center justify-center rounded-md focus-visible:outline-2 focus-visible:outline-offset-2"
            >
                <X className="size-5" strokeWidth={1.5} aria-hidden="true" />
            </button>
        </div>
    );
};
