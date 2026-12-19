import { AuthHeader } from '@/components/auth/auth-header';
import { FormField } from '@/components/shared/form-field';
import { Button } from '@/components/ui/button';
import { Form, Head, Link } from '@inertiajs/react';
import { Check } from 'lucide-react';

const roles = [
    {
        value: 'vendor',
        label: 'Vendor',
        hint: 'I apply for stands',
        dataTest: 'role-vendor',
    },
    {
        value: 'organizer',
        label: 'Organizer',
        hint: 'I list events and stands',
        dataTest: 'role-organizer',
    },
];

export default function RegisterPage() {
    return (
        <div>
            <Head title="Register" />
            <AuthHeader
                title="Create your account"
                description="Organizers list events. Vendors apply for stands. Pick your role below."
            />
            <Form className="space-y-5" action="/register" method="post">
                {({ errors, processing }) => (
                    <>
                        <fieldset>
                            <legend className="mb-2 text-sm font-medium">
                                I'm joining as
                            </legend>
                            <div className="grid gap-3 sm:grid-cols-2">
                                {roles.map((role) => (
                                    <label
                                        key={role.value}
                                        className="group border-input has-checked:border-primary has-checked:ring-primary has-focus-visible:outline-ring relative flex cursor-pointer items-start justify-between gap-3 rounded-lg border p-4 has-checked:ring-2 has-checked:ring-inset has-focus-visible:outline-2 has-focus-visible:outline-offset-2"
                                        data-test={role.dataTest}
                                    >
                                        <input
                                            type="radio"
                                            name="role"
                                            value={role.value}
                                            defaultChecked={
                                                role.value === 'vendor'
                                            }
                                            className="sr-only"
                                        />
                                        <span>
                                            <span className="block font-semibold">
                                                {role.label}
                                            </span>
                                            <span className="text-muted-foreground mt-0.5 block text-sm">
                                                {role.hint}
                                            </span>
                                        </span>
                                        <Check
                                            className="text-primary size-5 shrink-0 opacity-0 group-has-checked:opacity-100"
                                            aria-hidden="true"
                                        />
                                    </label>
                                ))}
                            </div>
                        </fieldset>
                        <div className="grid gap-5 sm:grid-cols-2">
                            <FormField
                                label="First name"
                                name="firstName"
                                type="text"
                                autoComplete="given-name"
                                placeholder="John"
                                errors={errors.firstName}
                                inputClassName="h-11"
                            />
                            <FormField
                                label="Last name"
                                name="lastName"
                                type="text"
                                autoComplete="family-name"
                                placeholder="Doe"
                                errors={errors.lastName}
                                inputClassName="h-11"
                            />
                        </div>
                        <FormField
                            label="Business name"
                            name="businessName"
                            type="text"
                            autoComplete="organization"
                            placeholder="eg., John's Bakery"
                            errors={errors.businessName}
                            inputClassName="h-11"
                        />
                        <FormField
                            label="Email address"
                            name="email"
                            type="email"
                            autoComplete="email"
                            placeholder="you@example.com"
                            errors={errors.email}
                            inputClassName="h-11"
                        />
                        <FormField
                            label="Password"
                            name="password"
                            type="password"
                            autoComplete="new-password"
                            placeholder="••••••••"
                            errors={errors.password}
                            inputClassName="h-11"
                        />
                        <Button
                            type="submit"
                            disabled={processing}
                            className="h-11 w-full text-base"
                        >
                            Create account
                        </Button>
                    </>
                )}
            </Form>
            <p className="text-muted-foreground mt-8 text-sm">
                Already have an account?{' '}
                <Link
                    href="/login"
                    className="text-foreground hover:text-primary font-medium underline underline-offset-4"
                >
                    Log in
                </Link>
            </p>
        </div>
    );
}
