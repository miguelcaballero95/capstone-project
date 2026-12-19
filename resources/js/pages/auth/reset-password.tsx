import { AuthHeader } from '@/components/auth/auth-header';
import { FormField } from '@/components/shared/form-field';
import { Button } from '@/components/ui/button';
import { Form, Head, Link, usePage } from '@inertiajs/react';

interface Props {
    token: string;
    email: string;
}

export default function ResetPassword({ token, email }: Props) {
    const { errors } = usePage().props;

    return (
        <div>
            <Head title="Reset Password" />
            <AuthHeader
                title="Choose a new password"
                description="Use at least 8 characters with upper and lower case, a number and a symbol."
            />
            {errors?.message && (
                <p className="text-destructive mb-4 text-sm">
                    {errors.message}
                </p>
            )}
            <Form action="/reset-password" method="post" className="space-y-5">
                {({ errors, processing }) => (
                    <>
                        <input type="hidden" name="token" value={token} />
                        <FormField
                            label="Email address"
                            name="email"
                            type="email"
                            autoComplete="email"
                            value={email}
                            readOnly
                            errors={errors.email}
                            inputClassName="read-only:text-muted-foreground h-11"
                        />
                        <FormField
                            label="New password"
                            name="password"
                            type="password"
                            autoComplete="new-password"
                            placeholder="Enter your new password"
                            errors={errors.password}
                            inputClassName="h-11"
                        />
                        <FormField
                            label="Confirm new password"
                            name="password_confirmation"
                            type="password"
                            autoComplete="new-password"
                            placeholder="Re-enter your new password"
                            errors={errors.password_confirmation}
                            inputClassName="h-11"
                        />
                        <Button
                            type="submit"
                            disabled={processing}
                            className="h-11 w-full text-base"
                        >
                            Reset password
                        </Button>
                    </>
                )}
            </Form>
            <p className="mt-8 text-sm">
                <Link
                    href="/login"
                    className="text-foreground hover:text-primary font-medium underline underline-offset-4"
                >
                    Back to log in
                </Link>
            </p>
        </div>
    );
}
