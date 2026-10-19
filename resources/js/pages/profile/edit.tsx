import { Button } from '@/components/ui/button';
import {
    Field,
    FieldDescription,
    FieldGroup,
    FieldLabel,
} from '@/components/ui/field';
import { Input } from '@/components/ui/input';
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
import { Building2, Lock, UserRound } from 'lucide-react';
import type { ReactNode } from 'react';

const categories = [
    { value: 'food', label: 'Food & Beverage' },
    { value: 'crafts', label: 'Arts & Crafts' },
    { value: 'clothing', label: 'Clothing & Accessories' },
    { value: 'home', label: 'Home & Decor' },
    { value: 'health', label: 'Health & Beauty' },
    { value: 'other', label: 'Other' },
];

const inputClass = 'h-10 rounded-xl bg-white px-3.5';

function Section({
    icon,
    title,
    description,
    children,
}: {
    icon: ReactNode;
    title: string;
    description: string;
    children: ReactNode;
}) {
    return (
        <section className="grid gap-6 p-6 md:grid-cols-[220px_1fr] md:gap-10 md:p-8">
            <div className="flex gap-3 md:flex-col">
                <span className="text-primary flex size-10 shrink-0 items-center justify-center rounded-lg bg-blue-50">
                    {icon}
                </span>
                <div>
                    <h2 className="text-sm font-bold">{title}</h2>
                    <p className="mt-1 text-sm leading-6 text-slate-500">
                        {description}
                    </p>
                </div>
            </div>
            <FieldGroup>{children}</FieldGroup>
        </section>
    );
}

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
                    <Section
                        icon={<UserRound size={20} />}
                        title="Personal information"
                        description="Your name and the email you use to sign in."
                    >
                        <div className="grid gap-5 sm:grid-cols-2">
                            <Field>
                                <FieldLabel htmlFor="firstName">
                                    First name
                                </FieldLabel>
                                <Input
                                    id="firstName"
                                    name="firstName"
                                    placeholder="John"
                                    autoComplete="given-name"
                                    className={inputClass}
                                />
                            </Field>
                            <Field>
                                <FieldLabel htmlFor="lastName">
                                    Last name
                                </FieldLabel>
                                <Input
                                    id="lastName"
                                    name="lastName"
                                    placeholder="Doe"
                                    autoComplete="family-name"
                                    className={inputClass}
                                />
                            </Field>
                        </div>
                        <Field>
                            <FieldLabel htmlFor="email">Email address</FieldLabel>
                            <Input
                                id="email"
                                name="email"
                                type="email"
                                placeholder="you@example.com"
                                autoComplete="email"
                                className={inputClass}
                            />
                        </Field>
                    </Section>

                    <Separator />

                    <Section
                        icon={<Building2 size={20} />}
                        title="Business"
                        description="How your business appears to organizers and visitors."
                    >
                        <Field>
                            <FieldLabel htmlFor="businessName">
                                Business name
                            </FieldLabel>
                            <Input
                                id="businessName"
                                name="businessName"
                                placeholder="eg., John's Bakery"
                                className={inputClass}
                            />
                        </Field>
                        <Field>
                            <FieldLabel htmlFor="category">Category</FieldLabel>
                            <Select name="category" items={categories}>
                                <SelectTrigger
                                    id="category"
                                    className="h-10! w-full rounded-xl bg-white px-3.5"
                                >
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
                                className="min-h-32 rounded-xl bg-white px-3.5 py-3"
                            />
                            <FieldDescription>
                                A short summary shown on your vendor profile.
                            </FieldDescription>
                        </Field>
                    </Section>

                    <Separator />

                    <Section
                        icon={<Lock size={20} />}
                        title="Security"
                        description="Leave blank to keep your current password."
                    >
                        <Field>
                            <FieldLabel htmlFor="password">Password</FieldLabel>
                            <Input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="••••••••"
                                autoComplete="new-password"
                                className={inputClass}
                            />
                        </Field>
                    </Section>

                    <div className="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end md:px-8">
                        <Button
                            type="button"
                            variant="outline"
                            className="h-10 rounded-xl px-5"
                        >
                            Cancel
                        </Button>
                        <Button
                            type="submit"
                            className="h-10 rounded-xl px-5 font-bold"
                        >
                            Save changes
                        </Button>
                    </div>
                </form>
            </div>
        </>
    );
}
