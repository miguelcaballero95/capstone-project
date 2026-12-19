import { Link } from '@inertiajs/react';
import clsx from 'clsx';

interface Props {
    paths: {
        path: string;
        label: string;
    }[];
    currentUrl: string;
}

export const MobileMenu = ({ paths, currentUrl }: Props) => {
    return (
        <nav
            aria-label="Main"
            className="border-border bg-card absolute z-10 w-full border-b px-6 py-4"
        >
            <div className="flex flex-col">
                {paths.map((path) => {
                    const isCurrent = currentUrl.startsWith(path.path);

                    return (
                        <Link
                            key={path.path}
                            href={path.path}
                            aria-current={isCurrent ? 'page' : undefined}
                            className={clsx(
                                'flex min-h-11 items-center border-l-2 pl-4 font-medium',
                                isCurrent
                                    ? 'border-primary text-foreground'
                                    : 'text-muted-foreground border-transparent',
                            )}
                        >
                            {path.label}
                        </Link>
                    );
                })}
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    className="text-destructive focus-visible:outline-ring mt-2 flex min-h-11 cursor-pointer items-center border-l-2 border-transparent pl-4 font-medium focus-visible:outline-2 focus-visible:outline-offset-2"
                >
                    Log out
                </Link>
            </div>
        </nav>
    );
};
