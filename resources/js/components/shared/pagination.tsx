import { Button, buttonVariants } from '@/components/ui/button';
import type { Paginated } from '@/types/pagination';
import { Link } from '@inertiajs/react';

type Props = {
    paginator: Paginated<unknown>;
    noun: string;
};

const buttonClass = 'h-11 px-4 md:h-9';

const PageLink = ({ url, label }: { url: string | null; label: string }) => {
    if (!url) {
        return (
            <Button variant="outline" className={buttonClass} disabled>
                {label}
            </Button>
        );
    }

    return (
        <Link
            href={url}
            className={buttonVariants({
                variant: 'outline',
                className: buttonClass,
            })}
        >
            {label}
        </Link>
    );
};

export const Pagination = ({ paginator, noun }: Props) => {
    const { from, to, total, last_page, prev_page_url, next_page_url } =
        paginator;

    if (last_page <= 1) return null;

    return (
        <nav
            aria-label="Pagination"
            className="flex flex-wrap items-center justify-between gap-4"
        >
            <p className="text-muted-foreground text-sm tabular-nums">
                {from && to ? `${from}-${to}` : '0'} of {total} {noun}
            </p>
            <div className="flex gap-2">
                <PageLink url={prev_page_url} label="Previous" />
                <PageLink url={next_page_url} label="Next" />
            </div>
        </nav>
    );
};
