import { Field, FieldDescription, FieldLabel } from '@/components/ui/field';
import { Textarea } from '@/components/ui/textarea';

type Props = {
    value?: string;
    error?: string;
};

export const EventDescription = ({ value = '', error }: Props) => {
    return (
        <Field>
            <FieldLabel htmlFor="description">Description</FieldLabel>
            <Textarea
                id="description"
                name="description"
                placeholder="Tell us about your event..."
                className="min-h-32"
                defaultValue={value}
            />
            {error && (
                <FieldDescription className="text-destructive">
                    {error}
                </FieldDescription>
            )}
        </Field>
    );
};
