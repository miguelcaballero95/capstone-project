import { Link, type InertiaLinkProps } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

type Props = {
    title: string;
    backHref: InertiaLinkProps['href'];
    backLabel: string;
};

export const ApplicationHeader = ({ title, backHref, backLabel }: Props) => {
    return (
        <header className="space-y-2">
            <Link
                href={backHref}
                className="text-primary focus-visible:outline-ring inline-flex min-h-11 items-center gap-1.5 text-sm font-medium underline-offset-4 hover:underline focus-visible:outline-2 md:min-h-9"
            >
                <ArrowLeft className="size-4" aria-hidden="true" />
                {backLabel}
            </Link>
            <h1 className="text-3xl leading-tight font-bold wrap-break-word md:text-[2.5rem]">
                {title}
            </h1>
        </header>
    );
};
