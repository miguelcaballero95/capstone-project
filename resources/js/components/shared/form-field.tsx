import { Field, FieldDescription, FieldLabel } from "@/components/ui/field";
import { Input } from "@/components/ui/input";

interface Props {
    label: string;
    name: string;
    errors?: string;
    type?: string;
    placeholder?: string;
    autoComplete?: string;
}

export const FormField = (props: Props) => {
    const {
        label,
        name,
        errors,
        type = 'text',
        placeholder = '',
        autoComplete = '',
    } = props;

    return (
        <Field>
            <FieldLabel
                htmlFor={name}
                className=""
            >
                {label}
            </FieldLabel>
            <Input
                id={name}
                name={name}
                type={type}
                autoComplete={autoComplete}
                placeholder={placeholder}
            />
            {errors && <FieldDescription className="text-destructive">{errors}</FieldDescription>}
        </Field>
    );
};
