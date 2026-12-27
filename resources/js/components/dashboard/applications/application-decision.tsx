import { updateStatus } from '@/actions/App/Http/Controllers/Dashboard/DashboardApplicationController';
import { Button } from '@/components/ui/button';
import type { DashboardApplication } from '@/types/event';
import { Form, usePage } from '@inertiajs/react';
import { useRef, useState } from 'react';
import { flushSync } from 'react-dom';

type Props = {
    application: DashboardApplication;
    vendorName: string;
};

type Choice = 'approved' | 'rejected';

const buttonClass = 'h-11 px-4 md:h-9';

const rejectClass = `${buttonClass} border-destructive text-destructive hover:text-destructive dark:border-destructive`;

export const ApplicationDecision = ({ application, vendorName }: Props) => {
    const { errors } = usePage().props;
    const [selected, setSelected] = useState<Choice | null>(null);
    const questionRef = useRef<HTMLParagraphElement>(null);
    const approveRef = useRef<HTMLButtonElement>(null);
    const rejectRef = useRef<HTMLButtonElement>(null);

    const { stand, is_stand_taken: isTaken } = application;
    const others = application.other_pending_count;
    // The stand can be taken while the confirmation is open.
    const choice = isTaken && selected === 'approved' ? null : selected;

    const ask = (next: Choice) => {
        flushSync(() => setSelected(next));
        questionRef.current?.focus();
    };

    const cancel = () => {
        const button = choice === 'approved' ? approveRef : rejectRef;

        flushSync(() => setSelected(null));
        button.current?.focus();
    };

    return (
        <section
            aria-labelledby="decision-title"
            className="bg-card rounded-lg border p-5"
        >
            <h2
                id="decision-title"
                className="font-heading text-xl font-semibold"
            >
                Decision
            </h2>

            {errors.status && (
                <p role="alert" className="text-destructive mt-2 text-sm">
                    {errors.status}
                </p>
            )}

            {choice === null ? (
                <>
                    {isTaken && (
                        <p className="mt-2 text-sm">
                            {stand.label} already has an approved vendor.
                        </p>
                    )}
                    <div className="mt-4 flex flex-wrap gap-3">
                        {!isTaken && (
                            <Button
                                ref={approveRef}
                                className={buttonClass}
                                onClick={() => ask('approved')}
                                data-test="approve-button"
                            >
                                Approve
                            </Button>
                        )}
                        <Button
                            ref={rejectRef}
                            variant="outline"
                            className={rejectClass}
                            onClick={() => ask('rejected')}
                            data-test="reject-button"
                        >
                            Reject
                        </Button>
                    </div>
                </>
            ) : (
                <Form
                    {...updateStatus.form(application.id)}
                    options={{ preserveScroll: true }}
                    className="mt-2"
                >
                    {({ processing }) => (
                        <>
                            <input type="hidden" name="status" value={choice} />
                            <p
                                ref={questionRef}
                                tabIndex={-1}
                                className="focus-visible:outline-ring font-semibold focus-visible:outline-2 focus-visible:outline-offset-2"
                            >
                                {choice === 'approved' ? 'Approve' : 'Reject'}{' '}
                                {vendorName} for {stand.label}?
                            </p>
                            <div className="mt-1 space-y-1 text-sm">
                                {choice === 'approved' && others > 0 && (
                                    <p>
                                        {others === 1
                                            ? '1 other pending application for this stand will be rejected.'
                                            : `${others} other pending applications for this stand will be rejected.`}
                                    </p>
                                )}
                                <p>This can't be undone.</p>
                            </div>
                            <div className="mt-4 flex flex-wrap gap-3">
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    className={
                                        choice === 'approved'
                                            ? buttonClass
                                            : `${buttonClass} bg-destructive text-background hover:bg-destructive/90`
                                    }
                                    data-test="confirm-decision-button"
                                >
                                    {choice === 'approved'
                                        ? 'Approve'
                                        : 'Reject'}
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    className={buttonClass}
                                    onClick={cancel}
                                    data-test="cancel-decision-button"
                                >
                                    Cancel
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            )}
        </section>
    );
};
