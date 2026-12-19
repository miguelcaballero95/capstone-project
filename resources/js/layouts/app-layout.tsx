import { SiteHeader } from '@/components/shared/header/site-header';
import { PropsWithChildren } from 'react';

// Dark for now. When the user setting exists, toggle the `dark` class
// here (or on <html>) and every token utility follows. See docs/design.md 4.4.
const theme = 'dark';

export default function AppLayout({ children }: PropsWithChildren) {
    return (
        <div className={`${theme} bg-background text-foreground min-h-screen`}>
            <SiteHeader />
            <main className="container py-8 md:py-12">{children}</main>
        </div>
    );
}
