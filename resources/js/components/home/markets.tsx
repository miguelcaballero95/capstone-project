import { buttonVariants } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';

export interface Option {
    value: string;
    label: string;
}

interface Props {
    categories: Option[];
    cities: Option[];
    showRegister: boolean;
}

const labels = (options: Option[]): string =>
    options
        .filter((option) => option.value !== 'other')
        .map((option) => option.label)
        .join(', ');

export const Markets = ({ categories, cities, showRegister }: Props) => {
    return (
        <section className="container">
            <div className="border-border border-t py-12 md:py-16">
                <h2 className="text-4xl leading-tight font-bold">
                    Markets across Ontario
                </h2>
                <p className="text-muted-foreground mt-3 max-w-prose text-lg">
                    Create an account to list an event or apply for a stand in
                    any of these cities. Choose organizer or vendor when you
                    sign up.
                </p>
                <div className="mt-8 grid max-w-4xl gap-8 md:grid-cols-2">
                    <div>
                        <h3 className="text-xl font-semibold">Categories</h3>
                        <p className="text-muted-foreground mt-2 leading-relaxed">
                            {labels(categories)}
                        </p>
                    </div>
                    <div>
                        <h3 className="text-xl font-semibold">Cities</h3>
                        <p className="text-muted-foreground mt-2 leading-relaxed">
                            {labels(cities)}
                        </p>
                    </div>
                </div>
                {showRegister && (
                    <Link
                        href="/register"
                        className={cn(
                            buttonVariants({ size: 'lg' }),
                            'mt-10 h-11 px-5 text-base',
                        )}
                        data-test="cta-register-link"
                    >
                        Create an account
                    </Link>
                )}
            </div>
        </section>
    );
};
