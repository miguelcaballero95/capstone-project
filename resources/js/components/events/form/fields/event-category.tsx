import { Field, FieldDescription, FieldLabel } from "@/components/ui/field";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { EventCategoryType } from "@/types/event";

type Props = {
    categories: EventCategoryType[];
    category?: string;
    error?: string;
}
export const EventCategory = ({ categories, category, error }: Props) => {
    return (
        <Field>
            <FieldLabel htmlFor="category">
                Category
            </FieldLabel>
            <Select
                name="category"
                items={categories}
                defaultValue={category}
            >
                <SelectTrigger id="category">
                    <SelectValue placeholder="Select a category" />
                </SelectTrigger>
                <SelectContent>
                    {categories.map((category) => (
                        <SelectItem
                            key={category.value}
                            value={category.value}
                        >
                            {category.label}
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
    )
}