import { FormField } from '@/components/shared/form-field';

type Props = {
    value?: string;
    error?: string;
};

export const EventLocation = ({ value = '', error }: Props) => {
    return (
        <FormField
            label="Street Address"
            name="location"
            placeholder="Bayfront Park, Hamilton"
            errors={error}
            value={value}
        />
    );
};
