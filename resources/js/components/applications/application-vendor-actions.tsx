import {
    destroy,
    edit,
} from '@/actions/App/Http/Controllers/ApplicationController';
import { Application } from '@/types/event';
import { Form, Link } from '@inertiajs/react';
import { Pencil, Trash } from 'lucide-react';
import { Button, buttonVariants } from '../ui/button';

type Props = {
    isOrganizer: boolean;
    application: null | Application;
};
export const ApplicationVendorActions = ({
    application,
    isOrganizer,
}: Props) => {
    if (!application || isOrganizer || application.status !== 'pending') {
        return null;
    }

    return (
        <div className="flex shrink-0 flex-wrap items-center gap-2">
            <Link
                href={edit(application.id)}
                type="button"
                data-test="edit-application-button"
                className={buttonVariants({
                    variant: 'secondary',
                    size: 'lg',
                })}
            >
                <Pencil aria-hidden="true" />
                Edit application
            </Link>
            <Form {...destroy.form(application.id)}>
                <Button
                    type="submit"
                    variant="destructive"
                    size="lg"
                    data-test="delete-application-button"
                >
                    <Trash aria-hidden="true" />
                    Delete application
                </Button>
            </Form>
        </div>
    );
};
