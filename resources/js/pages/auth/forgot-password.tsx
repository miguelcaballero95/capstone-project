import { store } from '@/actions/App/Http/Controllers/PasswordResetLinkController';
import { AuthHeader } from '@/components/auth/auth-header';
import { FormField } from '@/components/shared/form-field';
import { SuccessCard } from '@/components/shared/success-card';
import { Form, Head, Link } from '@inertiajs/react';

interface Props {
    status?: string;
}

export default function ForgotPasswordPage({ status }: Props) {
    return (
        <div className="mx-auto max-w-md">
            <Head title="Forgot Password" />
            {status ? (
                <SuccessCard
                    title="Email sent"
                    subtitle="Check your inbox"
                    message={status}
                    redirect={{
                        to: '/login',
                        text: 'Return to Login',
                    }}
                />
            ) : (
                <>
                    <AuthHeader
                        eyebrow="Forgot your password?"
                        title="Reset your password"
                        description="Enter your email address and we'll send you a link to reset your password."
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
                                />
                                <button
                                    type="submit"
                                    disabled={processing}
                                    className="bg-primary w-full cursor-pointer rounded-xl px-5 py-3.5 text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5"
                                >
                                    Send Reset Link
                                </button>
                            </>
                        )}
                    </Form>
                    <p className="mt-8 text-center text-sm text-slate-500">
                        Remember your password?{' '}
                        <Link
                            href="/login"
                            className="text-primary font-bold hover:underline"
                        >
                            Log in
                        </Link>
                    </p>
                </>
            )}
        </div>
    );
}
