import { FormField } from '@/components/shared/form-field';

type Props = {
    value?: string;
    error?: string;
};

export const EventName = ({ value = '', error }: Props) => {
    return (
        <FormField
            label="Event name"
            name="name"
            placeholder="Hamilton Summer Festival"
            errors={error}
            value={value}
        />
    );
};
