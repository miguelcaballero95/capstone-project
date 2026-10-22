import { FormSection } from '@/components/profile/form-section';
import { FormField } from '@/components/shared/form-field';
import { Button } from '@/components/ui/button';
import { Field, FieldDescription, FieldLabel } from '@/components/ui/field';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { Form, Head, usePage } from '@inertiajs/react';
import { Building2, CircleCheck, UserRound } from 'lucide-react';

interface Props {
    categories: { value: string; label: string }[];
    success?: string;
}

export default function EditProfilePage({ categories, success }: Props) {
    const {
        auth: { user },
    } = usePage().props;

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
                    {success && (
                        <div
                            role="status"
                            className="mt-4 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800 shadow-sm"
                        >
                            <CircleCheck
                                size={18}
                                className="shrink-0 text-green-600"
                            />
                            <p>{success}</p>
                        </div>
                    )}
                </div>

                <Form
                    action="/profile"
                    method="patch"
                    className="overflow-hidden rounded-xl bg-white shadow-md"
                >
                    {({ errors, processing, submit }) => (
                        <>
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
                                        value={user.first_name}
                                        errors={errors.firstName}
                                    />
                                    <FormField
                                        label="Last name"
                                        name="lastName"
                                        placeholder="Doe"
                                        autoComplete="family-name"
                                        value={user.last_name}
                                        errors={errors.lastName}
                                    />
                                </div>
                                <FormField
                                    label="Email address"
                                    name="email"
                                    type="email"
                                    placeholder="you@example.com"
                                    autoComplete="email"
                                    value={user.email}
                                    errors={errors.email}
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
                                    value={user.business_name}
                                    errors={errors.businessName}
                                />
                                <Field>
                                    <FieldLabel htmlFor="category">
                                        Category
                                    </FieldLabel>
                                    <Select
                                        name="category"
                                        items={categories}
                                        defaultValue={user.category}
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
                                    {errors.category && (
                                        <FieldDescription className="text-destructive">
                                            {errors.category}
                                        </FieldDescription>
                                    )}
                                </Field>
                                <Field>
                                    <FieldLabel htmlFor="description">
                                        Description
                                    </FieldLabel>
                                    <Textarea
                                        id="description"
                                        name="description"
                                        placeholder="Tell organizers what you sell and what makes your stall special..."
                                        defaultValue={user.description}
                                    />
                                    <FieldDescription>
                                        A short summary shown on your vendor
                                        profile.
                                    </FieldDescription>
                                </Field>
                            </FormSection>

                            <div className="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end md:px-8">
                                <Button type="button" variant="outline">
                                    Cancel
                                </Button>
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    onClick={submit}
                                >
                                    {processing ? 'Saving...' : 'Save Changes'}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
