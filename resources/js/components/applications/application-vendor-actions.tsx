import { Button, buttonVariants } from '@/components/ui/button';
import { destroy, edit } from '@/routes/applications';
import { Form, Link } from '@inertiajs/react';
import { useState } from 'react';

type Props = {
    applicationId: number;
};

const buttonClass = 'h-11 px-4 md:h-9';

export const ApplicationVendorActions = ({ applicationId }: Props) => {
    const [isConfirming, setIsConfirming] = useState(false);

    if (isConfirming) {
        return (
            <div className="bg-card space-y-4 rounded-lg border p-5">
                <p>Delete this application? This can&apos;t be undone.</p>
                <Form
                    {...destroy.form(applicationId)}
                    className="flex flex-wrap gap-3"
                >
                    {({ processing }) => (
                        <>
                            <Button
                                type="submit"
                                variant="destructive"
                                disabled={processing}
                                className={buttonClass}
                                data-test="confirm-delete-application-button"
                            >
                                Delete application
                            </Button>
                            <Button
                                type="button"
                                variant="outline"
                                className={buttonClass}
                                onClick={() => setIsConfirming(false)}
                            >
                                Cancel
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        );
    }

    return (
        <div className="flex flex-wrap gap-3">
            <Link
                href={edit(applicationId)}
                data-test="edit-application-button"
                className={buttonVariants({ className: buttonClass })}
            >
                Edit application
            </Link>
            <Button
                type="button"
                variant="outline"
                className={`${buttonClass} border-destructive text-destructive hover:text-destructive`}
                data-test="delete-application-button"
                onClick={() => setIsConfirming(true)}
            >
                Delete application
            </Button>
        </div>
    );
};
