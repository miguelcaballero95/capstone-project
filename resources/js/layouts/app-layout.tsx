import { SiteHeader } from "@/components/shared/header/site-header";
import { PropsWithChildren } from "react";

export default function AppLayout({ children }: PropsWithChildren) {
    return (
        <div className="bg-background min-h-screen">
            <SiteHeader />
            <main className="container flex-1 px-6 py-8 md:px-8">
                {children}
            </main>
        </div>
    );
}
