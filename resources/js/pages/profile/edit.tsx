import { FormSection } from '@/components/profile/form-section';
import { FormField } from '@/components/shared/form-field';
import { Button } from '@/components/ui/button';
import {
    Field,
    FieldDescription,
    FieldLabel
} from '@/components/ui/field';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { Head } from '@inertiajs/react';
import { Building2, UserRound } from 'lucide-react';

const categories = [
    { value: 'food', label: 'Food & Beverage' },
    { value: 'crafts', label: 'Arts & Crafts' },
    { value: 'clothing', label: 'Clothing & Accessories' },
    { value: 'home', label: 'Home & Decor' },
    { value: 'health', label: 'Health & Beauty' },
    { value: 'other', label: 'Other' },
];

export default function EditProfilePage() {
    return (
        <>
            <Head title="Edit Profile" />
            <div className="mx-auto max-w-4xl space-y-4">
                <div>
                    <h1 className="text-2xl font-bold tracking-tight">
                        Edit Profile
                    </h1>
                    <p className="text-sm text-slate-500">
                        Keep your details up to date.
                    </p>
                </div>

                <form className="overflow-hidden rounded-xl bg-white shadow-md">
                    <FormSection
                        icon={<UserRound size={20} />}
                        title="Personal information"
                        description="Your name and the email you use to sign in."
                    >
                        <div className="grid gap-5 sm:grid-cols-2">
                            <FormField
                                label="First name"
                                name="firstName"
                                placeholder="John"
                                autoComplete="given-name"
                            />
                            <FormField
                                label="Last name"
                                name="lastName"
                                placeholder="Doe"
                                autoComplete="family-name"
                            />
                        </div>
                        <FormField
                            label="Email address"
                            name="email"
                            type="email"
                            placeholder="you@example.com"
                            autoComplete="email"
                        />
                    </FormSection>

                    <Separator />

                    <FormSection
                        icon={<Building2 size={20} />}
                        title="Business"
                        description="How your business appears to organizers and visitors."
                    >
                        <FormField
                            label="Business name"
                            name="businessName"
                            placeholder="eg., John's Bakery"
                        />
                        <Field>
                            <FieldLabel htmlFor="category">Category</FieldLabel>
                            <Select name="category" items={categories}>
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
                        </Field>
                        <Field>
                            <FieldLabel htmlFor="description">
                                Description
                            </FieldLabel>
                            <Textarea
                                id="description"
                                name="description"
                                placeholder="Tell organizers what you sell and what makes your stall special..."
                            />
                            <FieldDescription>
                                A short summary shown on your vendor profile.
                            </FieldDescription>
                        </Field>
                    </FormSection>

                    <div className="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end md:px-8">
                        <Button type="button" variant="outline">
                            Cancel
                        </Button>
                        <Button type="submit">
                            Save changes
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}
