import { AuthHeader } from "@/components/auth/auth-header";
import { FormField } from "@/components/shared/form-field";
import { Form, Head, Link } from "@inertiajs/react";
import { Armchair, Store } from "lucide-react";

export default function RegisterPage() {
    return (
        <div className="max-w-4xl">
            <Head title="Register" />
            <AuthHeader
                eyebrow="Get started"
                title="Create your account"
                description="Join StallSpot and start building better event experiences."
            />
            <Form className="space-y-5" action="/register" method="post">
                {({ errors, processing }) => (
                    <>
                        <fieldset>
                            <legend className="mb-3 block text-sm font-semibold">
                                I'm joining as a...
                            </legend>
                            <div className="grid gap-3 md:grid-cols-2">
                                <label
                                    className="group relative cursor-pointer"
                                    data-test="role-vendor"
                                >
                                    <input
                                        type="radio"
                                        name="role"
                                        value="vendor"
                                        defaultChecked
                                        className="peer sr-only"
                                    />
                                    <span className="peer-checked:ring-primary peer-checked:[&>span:first-child]:bg-primary peer-checked:[&>span:last-child]:border-primary flex h-full items-center gap-3 rounded-xl bg-slate-100 p-4 transition group-hover:bg-slate-200 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:[&>span:first-child]:text-white peer-checked:[&>span:last-child>span]:opacity-100">
                                        <span className="text-primary flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-sm font-extrabold shadow-sm transition">
                                            <Store size={20} />
                                        </span>
                                        <span>
                                            <span className="block text-sm font-bold">
                                                Vendor
                                            </span>
                                            <span className="mt-0.5 block text-xs leading-5 text-slate-500">
                                                Sell goods & book stands
                                            </span>
                                        </span>
                                        <span className="peer-checked:border-primary ml-auto flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 border-slate-300">
                                            <span className="bg-primary h-2.5 w-2.5 rounded-full opacity-0 transition peer-checked:opacity-100" />
                                        </span>
                                    </span>
                                </label>
                                <label
                                    className="group relative cursor-pointer"
                                    data-test="role-organizer"
                                >
                                    <input
                                        type="radio"
                                        name="role"
                                        value="organizer"
                                        className="peer sr-only"
                                    />
                                    <span className="peer-checked:ring-primary peer-checked:[&>span:first-child]:bg-primary peer-checked:[&>span:last-child]:border-primary flex h-full items-center gap-3 rounded-xl bg-slate-100 p-4 transition group-hover:bg-slate-200 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:[&>span:first-child]:text-white peer-checked:[&>span:last-child>span]:opacity-100">
                                        <span className="text-primary flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-sm font-extrabold shadow-sm transition">
                                            <Armchair size={20} />
                                        </span>
                                        <span>
                                            <span className="block text-sm font-bold">
                                                Organizer
                                            </span>
                                            <span className="mt-0.5 block text-xs leading-5 text-slate-500">
                                                Create & host events
                                            </span>
                                        </span>
                                        <span className="ml-auto flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 border-slate-300">
                                            <span className="bg-primary h-2.5 w-2.5 rounded-full opacity-0 transition" />
                                        </span>
                                    </span>
                                </label>
                            </div>
                        </fieldset>
                        <div className="grid gap-5 sm:grid-cols-2">
                            <FormField
                                label="First Name"
                                name="firstName"
                                type="text"
                                autoComplete="name"
                                placeholder="John"
                                errors={errors.firstName}
                            />
                            <FormField
                                label="Last Name"
                                name="lastName"
                                type="text"
                                autoComplete="name"
                                placeholder="Doe"
                                errors={errors.lastName}
                            />
                        </div>
                        <FormField
                            label="Business Name"
                            name="businessName"
                            type="text"
                            placeholder="eg., John's Bakery"
                            errors={errors.businessName}
                        />
                        <FormField
                            label="Email address"
                            name="email"
                            type="email"
                            autoComplete="email"
                            placeholder="you@example.com"
                            errors={errors.email}
                        />
                        <FormField
                            label="Password"
                            name="password"
                            type="password"
                            placeholder="••••••••"
                            errors={errors.password}
                        />
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-primary w-full cursor-pointer rounded-xl px-5 py-3.5 text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5"
                        >
                            Create account
                        </button>
                    </>
                )}
            </Form>
            <p className="mt-8 text-center text-sm text-slate-500">
                Already have an account?{" "}
                <Link
                    href="/login"
                    className="text-primary font-bold hover:underline"
                >
                    Log in
                </Link>
            </p>
        </div>
    );
}
