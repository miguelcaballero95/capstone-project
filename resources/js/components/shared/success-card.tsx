import { buttonVariants } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import { Check } from 'lucide-react';

interface Props {
    title: string;
    message?: string;
    redirect?: {
        to: string;
        text: string;
    };
}

export const SuccessCard = (props: Props) => {
    const { title, message, redirect } = props;

    return (
        <div>
            <h1 className="text-[2.5rem] leading-[1.1] font-bold tracking-[-0.02em]">
                {title}
            </h1>
            {message && (
                <div className="border-success bg-success-surface mt-6 flex items-start gap-3 rounded-lg border-l-[3px] p-4">
                    <Check
                        className="text-success mt-0.5 size-5 shrink-0"
                        aria-hidden="true"
                    />
                    <p className="text-success-foreground">{message}</p>
                </div>
            )}
            {redirect && (
                <Link
                    href={redirect.to}
                    className={cn(
                        buttonVariants(),
                        'mt-8 h-11 w-full text-base',
                    )}
                >
                    {redirect.text}
                </Link>
            )}
        </div>
    );
};
