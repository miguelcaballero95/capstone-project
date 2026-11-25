import { Field, FieldDescription, FieldLabel } from '@/components/ui/field';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

type Props = {
    cities: {
        value: string;
        label: string;
    }[];
    city?: string;
    error?: string;
};

export const EventCity = ({ cities, city, error }: Props) => {
    return (
        <Field>
            <FieldLabel htmlFor="city">City</FieldLabel>
            <Select name="city" items={cities} defaultValue={city}>
                <SelectTrigger id="city">
                    <SelectValue placeholder="Select a city" />
                </SelectTrigger>
                <SelectContent>
                    {cities.map((city) => (
                        <SelectItem key={city.value} value={city.value}>
                            {city.label}
                        </SelectItem>
                    ))}
                </SelectContent>
            </Select>
            {error && (
                <FieldDescription className="text-destructive">
                    {error}
                </FieldDescription>
            )}
        </Field>
    );
};
