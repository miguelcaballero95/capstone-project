import {
    index,
    updateStatus,
} from "@/actions/App/Http/Controllers/ApplicationController";
import { show as showEvent } from "@/actions/App/Http/Controllers/EventController";
import { ApplicationStatus } from "@/components/applications/application-status";
import { Button, buttonVariants } from "@/components/ui/button";
import { Field, FieldDescription } from "@/components/ui/field";
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from "@/components/ui/select";
import { ApplicationType } from "@/types/event";
import { Form, Link, usePage } from "@inertiajs/react";
import {
    ArrowLeftIcon,
    CircleCheckIcon,
    InfoIcon,
    PencilIcon,
    Trash2Icon,
    TriangleAlertIcon,
} from "lucide-react";

type Props = {
    application: ApplicationType;
};

const reviewOptions = [
    { value: "approved", label: "Approve application" },
    { value: "rejected", label: "Reject application" },
];

export default function ShowApplicationPage({ application }: Props) {
    const page = usePage();
    const auth = page.props.auth;
    const flash = page.flash;

    const isOrganizer = auth.user.role === "organizer";

    const contactName = isOrganizer
        ? `${application.user.first_name} ${application.user.last_name}`
        : `${application.event.organizer.first_name} ${application.event.organizer.last_name}`;
    const contactBusinessName = isOrganizer
        ? application.user.business_name
        : application.event.organizer.business_name;
    const contactEmail = isOrganizer
        ? application.user.email
        : application.event.organizer.email;

    return (
        <div className="space-y-4">
            <Link
                href={index()}
                className={
                    buttonVariants({ size: "sm", variant: "ghost" }) +
                    " text-primary"
                }
            >
                <ArrowLeftIcon aria-hidden="true" />
                Back to applications
            </Link>

            {flash.success && (
                <div
                    role="status"
                    className="flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm leading-6 text-green-900"
                >
                    <CircleCheckIcon
                        aria-hidden="true"
                        className="mt-0.5 size-4 shrink-0 text-green-700"
                    />
                    <p>{flash.success}</p>
                </div>
            )}

            <header className="flex items-start justify-between gap-4">
                <div className="space-y-3">
                    <ApplicationStatus applicationStatus={application.status} />
                    <h1 className="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        <Link
                            href={showEvent(application.event.id)}
                            className="underline-offset-4 hover:underline"
                        >
                            {application.event.name}
                        </Link>
                    </h1>
                </div>

                {!isOrganizer && application.status === "pending" && (
                    <div className="flex shrink-0 gap-2">
                        <Link
                            href="#"
                            aria-label="Edit application"
                            title="Edit application"
                            className={buttonVariants({
                                variant: "outline",
                                size: "icon-lg",
                            })}
                        >
                            <PencilIcon aria-hidden="true" />
                        </Link>
                        <Link
                            href="#"
                            aria-label="Delete application"
                            title="Delete application"
                            className={buttonVariants({
                                variant: "destructive",
                                size: "icon-lg",
                            })}
                        >
                            <Trash2Icon aria-hidden="true" />
                        </Link>
                    </div>
                )}
            </header>

            {!isOrganizer && application.status === "approved" && (
                <div
                    role="note"
                    className="flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-4 text-sm leading-6 text-slate-700"
                >
                    <InfoIcon
                        aria-hidden="true"
                        className="mt-0.5 size-4 shrink-0 text-blue-700"
                    />
                    <p>
                        If you have a question or want to change or cancel the
                        application, contact the organizer directly.
                    </p>
                </div>
            )}

            <dl className="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        {isOrganizer ? "Applicant" : "Organizer"}
                    </dt>
                    <dd className="space-y-0.5">
                        <p className="font-bold text-slate-950">
                            {contactName}
                        </p>
                        {contactBusinessName && (
                            <p className="text-slate-600">
                                {contactBusinessName}
                            </p>
                        )}
                        <a
                            href={`mailto:${contactEmail}`}
                            className="text-primary underline-offset-4 hover:underline"
                        >
                            {contactEmail}
                        </a>
                    </dd>
                </div>

                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        Stand
                    </dt>
                    <dd className="font-bold text-slate-950">
                        {application.stand.label}
                    </dd>
                </div>
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        Submitted
                    </dt>
                    <dd className="text-slate-600">
                        {application.submitted_at}
                    </dd>
                </div>
                <div className="grid gap-1 px-6 py-5 sm:grid-cols-[10rem_1fr] sm:gap-6">
                    <dt className="text-sm font-semibold text-slate-500">
                        Message
                    </dt>
                    <dd className="max-w-prose leading-7 whitespace-pre-line text-slate-600">
                        {application.message}
                    </dd>
                </div>
            </dl>

            {isOrganizer && application.status === "pending" && (
                <section className="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 className="text-lg font-bold text-slate-950">Review</h2>

                    <div
                        role="alert"
                        className="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900"
                    >
                        <TriangleAlertIcon
                            aria-hidden="true"
                            className="mt-0.5 size-4 shrink-0 text-amber-700"
                        />
                        <p>
                            This action is irreversible. Once submitted, the
                            stand will no longer accept applications and all
                            other applications for it will be marked as
                            rejected.
                        </p>
                    </div>

                    <Form
                        {...updateStatus.form({
                            application: application.id,
                        })}
                        className="space-y-4"
                    >
                        {({ errors, processing }) => (
                            <>
                                <Field>
                                    <Select name="status" items={reviewOptions}>
                                        <SelectTrigger
                                            id="review"
                                            className="w-full sm:w-72"
                                        >
                                            <SelectValue placeholder="Approve or reject" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {reviewOptions.map((option) => (
                                                <SelectItem
                                                    key={option.value}
                                                    value={option.value}
                                                >
                                                    {option.label}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    {errors.status && (
                                        <FieldDescription className="text-destructive">
                                            {errors.status}
                                        </FieldDescription>
                                    )}
                                </Field>
                                <Button type="submit" disabled={processing}>
                                    {processing
                                        ? "Submitting..."
                                        : "Submit review"}
                                </Button>
                            </>
                        )}
                    </Form>
                </section>
            )}
        </div>
    );
}
