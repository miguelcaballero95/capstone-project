import { SuccessAlert } from '@/components/shared/alerts/success';
import { FormField } from '@/components/shared/form-field';
import { FormSection } from '@/components/shared/form-section';
import { Button } from '@/components/ui/button';
import { Field, FieldDescription, FieldLabel } from '@/components/ui/field';
import { Textarea } from '@/components/ui/textarea';
import type { RouteFormDefinition } from '@/wayfinder';
import { Form, Head, usePage } from '@inertiajs/react';

type Props = {
    action: RouteFormDefinition<'post'>;
};

export const ProfileForm = ({ action }: Props) => {
    const {
        auth: { user },
    } = usePage().props;

    // Both profile routes require login.
    if (!user) {
        return null;
    }

    const isOrganizer = user.role === 'organizer';

    return (
        <>
            <Head title="Profile" />
            <Form {...action} className="mx-auto max-w-4xl space-y-6">
                {({ errors, processing }) => (
                    <>
                        <div className="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <h1 className="font-heading text-[2.5rem] leading-[1.1] font-bold tracking-[-0.02em]">
                                    Profile
                                </h1>
                                <p className="text-muted-foreground mt-2 max-w-prose">
                                    Keep your details up to date.
                                </p>
                            </div>
                            <Button
                                type="submit"
                                disabled={processing}
                                className="h-11 px-5 text-base"
                            >
                                {processing ? 'Saving...' : 'Save changes'}
                            </Button>
                        </div>

                        <SuccessAlert />

                        <FormSection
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

                        <FormSection
                            title="Business"
                            description={
                                isOrganizer
                                    ? 'How your business information appears to vendors.'
                                    : 'How your business information appears to organizers.'
                            }
                        >
                            <FormField
                                label="Business name"
                                name="businessName"
                                placeholder="eg., John's Bakery"
                                value={user.business_name}
                                errors={errors.businessName}
                            />
                            <Field>
                                <FieldLabel htmlFor="description">
                                    Description
                                </FieldLabel>
                                <Textarea
                                    id="description"
                                    name="description"
                                    placeholder={
                                        isOrganizer
                                            ? 'We organize events for local businesses...'
                                            : 'We are a local bakery specializing in artisan bread...'
                                    }
                                    defaultValue={user.description}
                                />
                                <FieldDescription>
                                    {isOrganizer
                                        ? 'A short summary shown on your organizer profile.'
                                        : 'A short summary shown on your vendor profile.'}
                                </FieldDescription>
                            </Field>
                        </FormSection>
                    </>
                )}
            </Form>
        </>
    );
};
