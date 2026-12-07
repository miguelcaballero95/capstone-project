import { update } from "@/actions/App/Http/Controllers/ProfileController";
import { SuccessAlert } from "@/components/shared/alerts/success";
import { FormField } from "@/components/shared/form-field";
import { FormSection } from "@/components/shared/form-section";
import { Button } from "@/components/ui/button";
import { Field, FieldDescription, FieldLabel } from "@/components/ui/field";
import { Separator } from "@/components/ui/separator";
import { Textarea } from "@/components/ui/textarea";
import { Form, Head, usePage } from "@inertiajs/react";
import { Building2, UserRound } from "lucide-react";

interface Props {
    success?: string;
}

export default function EditProfilePage({ success }: Props) {
    const {
        auth: { user },
    } = usePage().props;

    const isOrganizer = user.role === "organizer";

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
                    <SuccessAlert />
                </div>

                <Form
                    {...update.form()}
                    className="overflow-hidden rounded-xl bg-white shadow-md"
                >
                    {({ errors, processing }) => (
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
                                description={
                                    isOrganizer
                                        ? "How your business information appears to vendors"
                                        : "How your business information appears to organizers."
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
                                                ? "We organize events for local businesses..."
                                                : "We are a local bakery specializing in artisan bread..."
                                        }
                                        defaultValue={user.description}
                                    />
                                    <FieldDescription>
                                        {isOrganizer
                                            ? "A short summary shown on your organizer profile."
                                            : "A short summary shown on your vendor profile."}
                                    </FieldDescription>
                                </Field>
                            </FormSection>

                            <div className="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end md:px-8">
                                <Button type="submit" disabled={processing}>
                                    {processing ? "Saving..." : "Save Changes"}
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}
