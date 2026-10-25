import { FieldGroup } from '@/components/ui/field';
import { ReactNode } from 'react';

interface Props {
    icon: ReactNode;
    title: string;
    description: string;
    children: ReactNode;
}

export const FormSection = ({ icon, title, description, children }: Props) => {
    return (
        <section className="grid gap-6 p-6 md:grid-cols-[220px_1fr] md:gap-10 md:p-8">
            <div className="flex gap-3 md:flex-col">
                <span className="text-primary flex size-10 shrink-0 items-center justify-center rounded-lg bg-blue-50">
                    {icon}
                </span>
                <div>
                    <h2 className="text-sm font-bold">{title}</h2>
                    <p className="mt-1 text-sm leading-6 text-slate-500">
                        {description}
                    </p>
                </div>
            </div>
            <FieldGroup>{children}</FieldGroup>
        </section>
    );
};
