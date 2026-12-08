import { store } from "@/actions/App/Http/Controllers/ApplicationController";
import { ApplicationFormLayout } from "@/components/applications/application-form-layout";
import { Button } from "@/components/ui/button";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { EventDetails, Stand } from "@/types/event";
import { Form, Head } from "@inertiajs/react";
import { Send } from "lucide-react";

type Props = {
    stand: Stand & {
        event: EventDetails;
    };
};

export default function CreateApplicationPage({ stand }: Props) {
    const { event } = stand;
    return (
        <>
            <Head title="Create Application" />
            <ApplicationFormLayout stand={stand}>
                <Form action={store()} method="post" className="mt-5 space-y-5">
                    {({ errors, processing }) => (
                        <>
                            <input
                                type="hidden"
                                name="stand_id"
                                value={stand.id}
                            />
                            <div className="space-y-2">
                                <Label htmlFor="message">
                                    Message of interest
                                </Label>
                                <Textarea
                                    id="message"
                                    name="message"
                                    rows={6}
                                    required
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
                            <Button
                                type="submit"
                                disabled={processing}
                                className="btn-primary flex items-center justify-center gap-2 sm:w-auto sm:px-6"
                            >
                                <Send className="size-4" aria-hidden="true" />
                                Send application
                            </Button>
                        </>
                    )}
                </Form>
            </ApplicationFormLayout>
        </>
    );
}
