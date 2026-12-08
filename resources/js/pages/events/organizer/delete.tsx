import { destroy } from "@/actions/App/Http/Controllers/EventController";
import { Button } from "@/components/ui/button";
import { Form } from "@inertiajs/react";
import { Trash } from "lucide-react";

type Props = {
    event: {
        id: number;
        name: string;
        stands: number;
        applications: number;
    };
};
export default function DeleteEventPage({ event }: Props) {
    console.log(event);
    return (
        <div>
            Delete Event
            <Form action={destroy(event.id)} method="delete">
                <Button type="submit" variant="destructive">
                    <Trash />
                    Delete Event
                </Button>
            </Form>
        </div>
    );
}
