import { createInertiaApp } from "@inertiajs/react";
import AppLayout from "./layouts/app-layout";
import ApplicationsLayout from "./layouts/applications-layout";
import AuthLayout from "./layouts/auth-layout";

const appName = import.meta.env.VITE_APP_NAME || "Laravel";

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: {
        color: "#4B5563",
    },
    layout: (name) => {
        if (name === "home/index") {
            return null;
        }

        if (name.startsWith("auth/")) {
            return AuthLayout;
        }

        if (name.startsWith("applications/")) {
            if (name === "applications/index") {
                return AppLayout;
            }

            return { app: AppLayout, applications: ApplicationsLayout };
        }

        return AppLayout;
    },
});
