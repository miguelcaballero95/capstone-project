import { Button } from '@/components/ui/button';
import type { Appearance } from '@/hooks/use-appearance';
import { Link } from '@inertiajs/react';
import clsx from 'clsx';
import { Monitor, Moon, Sun } from 'lucide-react';

const appearanceOptions = [
    { value: 'light', label: 'Light', Icon: Sun },
    { value: 'dark', label: 'Dark', Icon: Moon },
    { value: 'system', label: 'System', Icon: Monitor },
] as const satisfies readonly {
    value: Appearance;
    label: string;
    Icon: typeof Sun;
}[];

interface Props {
    paths: {
        path: string;
        label: string;
    }[];
    currentUrl: string;
    isGuest: boolean;
    appearance: Appearance;
    onAppearanceChange: (appearance: Appearance) => void;
}

export const MobileMenu = ({
    paths,
    currentUrl,
    isGuest,
    appearance,
    onAppearanceChange,
}: Props) => {
    return (
        <nav
            aria-label="Main"
            className="border-border bg-card absolute z-10 w-full border-b px-6 py-4"
        >
            <div className="flex flex-col">
                {[
                    ...paths,
                    ...(isGuest
                        ? [
                              { path: '/login', label: 'Log in' },
                              { path: '/register', label: 'Create account' },
                          ]
                        : []),
                ].map((path) => {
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
                <div
                    role="group"
                    aria-label="Theme"
                    className="mt-2 flex gap-2 border-l-2 border-transparent pl-4"
                >
                    {appearanceOptions.map(({ value, label, Icon }) => (
                        <Button
                            key={value}
                            type="button"
                            variant={
                                appearance === value ? 'secondary' : 'ghost'
                            }
                            aria-pressed={appearance === value}
                            onClick={() => onAppearanceChange(value)}
                            className="min-h-11 flex-1 cursor-pointer"
                        >
                            <Icon strokeWidth={1.5} />
                            {label}
                        </Button>
                    ))}
                </div>
                {!isGuest && (
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        className="text-destructive focus-visible:outline-ring mt-2 flex min-h-11 cursor-pointer items-center border-l-2 border-transparent pl-4 font-medium focus-visible:outline-2 focus-visible:outline-offset-2"
                    >
                        Log out
                    </Link>
                )}
            </div>
        </nav>
    );
};
