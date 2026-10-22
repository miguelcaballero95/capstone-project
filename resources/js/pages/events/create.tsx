import { FormField } from "@/components/shared/form-field";
import { Form } from "@inertiajs/react";

export default function CreateEventPage() {
    return (
        <div>
            <h1>Super amazing creating title</h1>
            <p>Some content for the create event page.</p>
            <Form action="/events" method="post">
                {({ errors, processing, submit }) => (
                    <>
                        <FormField
                            label="Event Name"
                            name="name"
                            type="text"
                            placeholder="Hamilton Summer Festival"
                            errors={errors.name}
                        />
                        <div className="grid grid-cols-2 gap-4">
                            <FormField
                                label="Location"
                                name="location"
                                type="text"
                                placeholder="Bayfront Park, Hamilton"
                                errors={errors.location}

                            />
                        </div>
                    </>
                )}
            </Form>
        </div>
    )
}