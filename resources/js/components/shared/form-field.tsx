import { Field, FieldDescription, FieldLabel } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { CircleAlert } from 'lucide-react';

interface Props {
    label: string;
    name: string;
    value?: string;
    errors?: string;
    type?: string;
    placeholder?: string;
    autoComplete?: string;
    readOnly?: boolean;
    inputClassName?: string;
}

export const FormField = (props: Props) => {
    const {
        label,
        name,
        errors,
        value,
        type = 'text',
        placeholder = '',
        autoComplete = '',
        readOnly = false,
        inputClassName,
    } = props;

    return (
        <Field>
            <FieldLabel htmlFor={name}>{label}</FieldLabel>
            <Input
                id={name}
                name={name}
                type={type}
                autoComplete={autoComplete}
                placeholder={placeholder}
                defaultValue={value}
                readOnly={readOnly}
                aria-invalid={Boolean(errors)}
                className={inputClassName}
            />
            {errors && (
                <FieldDescription className="text-destructive flex items-start gap-1.5">
                    <CircleAlert
                        className="mt-0.5 size-4 shrink-0"
                        aria-hidden="true"
                    />
                    {errors}
                </FieldDescription>
            )}
        </Field>
    );
};
