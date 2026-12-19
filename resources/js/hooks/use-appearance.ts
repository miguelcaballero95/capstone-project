import { useEffect, useState } from 'react';

export type Appearance = 'light' | 'dark' | 'system';

const STORAGE_KEY = 'appearance';
const DARK_QUERY = '(prefers-color-scheme: dark)';

export const isAppearance = (value: unknown): value is Appearance =>
    value === 'light' || value === 'dark' || value === 'system';

const readAppearance = (): Appearance => {
    const stored = localStorage.getItem(STORAGE_KEY);

    return isAppearance(stored) ? stored : 'system';
};

const applyAppearance = (appearance: Appearance) => {
    const isDark =
        appearance === 'dark' ||
        (appearance === 'system' && window.matchMedia(DARK_QUERY).matches);

    document.documentElement.classList.toggle('dark', isDark);
};

export const useAppearance = () => {
    const [appearance, setAppearance] = useState<Appearance>(readAppearance);

    useEffect(() => {
        applyAppearance(appearance);

        if (appearance !== 'system') {
            return;
        }

        const mediaQuery = window.matchMedia(DARK_QUERY);
        const onChange = () => applyAppearance('system');

        mediaQuery.addEventListener('change', onChange);

        return () => mediaQuery.removeEventListener('change', onChange);
    }, [appearance]);

    const updateAppearance = (next: Appearance) => {
        localStorage.setItem(STORAGE_KEY, next);
        setAppearance(next);
    };

    return { appearance, updateAppearance };
};
