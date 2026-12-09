import { updateStatus } from '@/actions/App/Http/Controllers/ApplicationController';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Application } from '@/types/event';
import { Form, Head, setLayoutProps, usePage } from '@inertiajs/react';
import { Building2, Mail, TriangleAlert } from 'lucide-react';

type Props = {
    application: Application;
};

export default function ShowApplicationPage({ application }: Props) {
    setLayoutProps('applications', {
        isShowPage: true,
    });

    const { auth } = usePage().props;
    const isOrganizer = auth.user.role === 'organizer';

    return (
        <>
            <Head title="Application Details" />
            {isOrganizer && (
                <section className="mb-4 space-y-3">
                    <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                        Applicant
                    </h2>
                    {application.applicant.business_name && (
                        <div className="flex items-center gap-2">
                            <dt className="sr-only">Business Name</dt>
                            <Building2
                                className="size-4 shrink-0 text-blue-700"
                                aria-hidden="true"
                            />
                            <dd>{application.applicant.business_name}</dd>
                        </div>
                    )}
                    <div className="flex items-center gap-2">
                        <dt className="sr-only">Organizer email</dt>
                        <Mail
                            className="size-4 shrink-0 text-blue-700"
                            aria-hidden="true"
                        />
                        <dd>{application.applicant.email}</dd>
                    </div>
                </section>
            )}
            <h2 className="text-lg font-extrabold tracking-tight text-slate-950">
                Message of interest
            </h2>
            <p className="mt-4">{application.message}</p>
            {isOrganizer && application.status === 'pending' && (
                <div className="mt-6 border-t border-slate-100 pt-6">
                    <h2 className="text-xl font-extrabold tracking-tight text-slate-950">
                        Review application
                    </h2>
                    <p className="mt-1 text-sm text-slate-600">
                        Approve or reject this application.
                    </p>
                    <div
                        role="alert"
                        className="mt-4 flex items-center gap-3 rounded-xl text-sm text-amber-700"
                    >
                        <TriangleAlert
                            className="size-4 shrink-0 text-amber-700"
                            aria-hidden="true"
                        />
                        <p>
                            <span className="font-semibold">
                                This action is irreversible.
                            </span>{' '}
                            Once you submit, the status can no longer be
                            changed.
                        </p>
                    </div>
                    <Form
                        {...updateStatus.form(application.id)}
                        className="mt-5 space-y-5"
                    >
                        {({ errors, processing }) => (
                            <>
                                <div className="space-y-2">
                                    <Label htmlFor="status">Status</Label>
                                    <Select name="status">
                                        <SelectTrigger
                                            id="status"
                                            aria-invalid={!!errors.status}
                                            className="w-full bg-white sm:w-64"
                                        >
                                            <SelectValue placeholder="Select a status" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="approved">
                                                Approve
                                            </SelectItem>
                                            <SelectItem value="rejected">
                                                Reject
                                            </SelectItem>
                                        </SelectContent>
                                    </Select>
                                    {errors.status && (
                                        <p className="text-destructive text-sm font-medium">
                                            {errors.status}
                                        </p>
                                    )}
                                </div>
                                <Button
                                    type="submit"
                                    disabled={processing}
                                    data-test="update-status-button"
                                >
                                    Update status
                                </Button>
                            </>
                        )}
                    </Form>
                </div>
            )}
        </>
    );
}
