import { SiteHeader } from '@/components/shared/header/site-header';
import { PropsWithChildren } from 'react';

export default function AppLayout({ children }: PropsWithChildren) {
    return (
        <div className="bg-background text-foreground min-h-screen">
            <SiteHeader />
            <main className="container py-8 md:py-12">{children}</main>
        </div>
    );
}
