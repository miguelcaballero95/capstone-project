import { createInertiaApp } from '@inertiajs/react';
import AppLayout from './layouts/app-layout';
import ApplicationsLayout from './layouts/applications-layout';
import AuthLayout from './layouts/auth-layout';
import DashboardLayout from './layouts/dashboard-layout';

const appName = import.meta.env.VITE_APP_NAME || 'StallSpot';

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    progress: {
        color: '#0B5B4C',
    },
    layout: (name) => {
        if (name === 'home/index') {
            return null;
        }

        if (name.startsWith('auth/')) {
            return AuthLayout;
        }

        if (name.startsWith('dashboard/')) {
            return DashboardLayout;
        }

        if (name.startsWith('applications/')) {
            if (name === 'applications/index') {
                return AppLayout;
            }

            return { app: AppLayout, applications: ApplicationsLayout };
        }

        return AppLayout;
    },
});
