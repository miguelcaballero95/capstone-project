import { store } from '@/actions/App/Http/Controllers/PasswordResetLinkController';
import { AuthHeader } from '@/components/auth/auth-header';
import { FormField } from '@/components/shared/form-field';
import { SuccessCard } from '@/components/shared/success-card';
import { Button } from '@/components/ui/button';
import { Form, Head, Link } from '@inertiajs/react';

interface Props {
    status?: string;
}

export default function ForgotPasswordPage({ status }: Props) {
    return (
        <div>
            <Head title="Forgot Password" />
            {status ? (
                <SuccessCard
                    title="Check your email"
                    message={status}
                    redirect={{
                        to: '/login',
                        text: 'Back to log in',
                    }}
                />
            ) : (
                <>
                    <AuthHeader
                        title="Reset your password"
                        description="Enter your email and we'll send a link to reset your password."
                    />
                    <Form action={store()} method="post" className="space-y-5">
                        {({ errors, processing }) => (
                            <>
                                <FormField
                                    label="Email address"
                                    name="email"
                                    type="email"
                                    autoComplete="email"
                                    placeholder="you@example.com"
                                    errors={errors.email}
                                    inputClassName="h-11"
                                />
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    className="h-11 w-full text-base"
                                >
                                    Send reset link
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
                </>
            )}
        </div>
    );
}
