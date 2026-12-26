import { edit } from '@/actions/App/Http/Controllers/Dashboard/DashboardEventController';
import { destroy } from '@/actions/App/Http/Controllers/EventController';
import { Button, buttonVariants } from '@/components/ui/button';
import { Form, Head, Link } from '@inertiajs/react';
import { Trash } from 'lucide-react';

type Props = {
    event: {
        id: number;
        name: string;
        stands: number;
        applications: number;
    };
};

export default function DeleteEventPage({ event }: Props) {
    return (
        <>
            <Head title="Delete Event" />
            <div className="mx-auto space-y-4">
                <h1 className="text-2xl font-bold tracking-tight">
                    Delete {event.name}?
                </h1>
                <p className="text-sm text-slate-600">
                    This action is irreversible. The following will be
                    permanently deleted:
                </p>
                <ul className="list-disc pl-5 text-sm">
                    <li>{event.stands} stands</li>
                    <li>{event.applications} applications</li>
                </ul>
                <Form {...destroy.form(event.id)} className="flex gap-2">
                    {({ processing }) => (
                        <>
                            <Button
                                type="submit"
                                variant="destructive"
                                disabled={processing}
                                data-testid="delete-event-button"
                            >
                                <Trash />
                                Delete event
                            </Button>
                            <Link
                                href={edit(event.id)}
                                className={buttonVariants({
                                    variant: 'outline',
                                })}
                                data-test="cancel-event-button"
                            >
                                Cancel
                            </Link>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
