import {
    show,
    update,
} from "@/actions/App/Http/Controllers/ApplicationController";
import { Button, buttonVariants } from "@/components/ui/button";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Application, Stand } from "@/types/event";
import { Form, Head, Link } from "@inertiajs/react";

type Props = {
    stand: Stand;
    application: Application;
};
export default function EditApplicationPage({ stand, application }: Props) {
    return (
        <>
            <Head title="Edit Application" />
            <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                Your application
            </h2>
            <p className="mt-1 text-sm text-slate-600">
                Tell the organizer why this stand is a good fit for you.
            </p>
            <Form {...update.form(application.id)} className="mt-5 space-y-5">
                {({ errors, processing }) => (
                    <>
                        <input type="hidden" name="stand_id" value={stand.id} />
                        <div className="space-y-2">
                            <Label htmlFor="message">Message of interest</Label>
                            <Textarea
                                id="message"
                                name="message"
                                rows={6}
                                defaultValue={application.message}
                                placeholder="Introduce yourself, what you'll showcase, and what you need from the stand."
                                aria-invalid={!!errors.message}
                                className="min-h-40 bg-white"
                            />
                            {errors.message && (
                                <p className="text-destructive text-sm font-medium">
                                    {errors.message}
                                </p>
                            )}
                        </div>
                        <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <Link
                                href={show(application.id)}
                                className={buttonVariants({
                                    variant: "outline",
                                })}
                            >
                                Cancel
                            </Link>
                            <Button
                                type="submit"
                                disabled={processing}
                                data-test="update-application-button"
                            >
                                Update application
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </>
    );
}
