import { AuthHeader } from '@/components/auth/auth-header';
import { FormField } from '@/components/shared/form-field';
import { Button } from '@/components/ui/button';
import { Form, Head, Link } from '@inertiajs/react';

interface Props {
    status?: string;
}

export default function LoginPage({ status }: Props) {
    return (
        <div>
            <Head title="Login" />
            <AuthHeader
                title="Log in"
                description="Use the email you signed up with."
            />
            {status && (
                <p className="text-success mb-4 text-base font-medium">
                    {status}
                </p>
            )}
            <Form action="/login" method="post" className="space-y-5">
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
                        <FormField
                            label="Password"
                            name="password"
                            type="password"
                            autoComplete="current-password"
                            placeholder="••••••••"
                            errors={errors.password}
                            inputClassName="h-11"
                        />
                        <Link
                            href="/forgot-password"
                            className="text-primary inline-block text-sm underline-offset-4 hover:underline"
                        >
                            Forgot your password?
                        </Link>
                        <Button
                            type="submit"
                            disabled={processing}
                            className="h-11 w-full text-base"
                            data-test="login-submit"
                        >
                            Log in
                        </Button>
                    </>
                )}
            </Form>
            <p className="text-muted-foreground mt-8 text-sm">
                New here?{' '}
                <Link
                    href="/register"
                    className="text-foreground hover:text-primary font-medium underline underline-offset-4"
                >
                    Create an account
                </Link>
            </p>
        </div>
    );
}
