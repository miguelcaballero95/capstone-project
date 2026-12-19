import { FieldGroup } from '@/components/ui/field';
import { ReactNode } from 'react';

interface Props {
    icon?: ReactNode;
    title: string;
    description: string;
    children: ReactNode;
}

export const FormSection = ({ icon, title, description, children }: Props) => {
    return (
        <section className="border-border bg-card grid gap-6 rounded-lg border p-6 md:grid-cols-[240px_1fr] md:gap-10 md:p-8">
            <div>
                <h2 className="font-heading flex items-center gap-2 text-[1.5625rem] leading-[1.2] font-semibold tracking-[-0.01em]">
                    {icon && (
                        <span
                            className="text-muted-foreground shrink-0"
                            aria-hidden="true"
                        >
                            {icon}
                        </span>
                    )}
                    {title}
                </h2>
                <p className="text-muted-foreground mt-2 text-sm">
                    {description}
                </p>
            </div>
            <FieldGroup>{children}</FieldGroup>
        </section>
    );
};
