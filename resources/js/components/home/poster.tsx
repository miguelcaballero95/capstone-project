import { cn } from '@/lib/utils';
import type { CSSProperties } from 'react';

export type PosterTone = 'canopy' | 'tomato' | 'chalk' | 'marigold';

export interface PosterProps {
    title: string;
    category: string;
    date: string;
    standsLine: string;
    tone: PosterTone;
    className?: string;
    style?: CSSProperties;
}

const tones: Record<PosterTone, string> = {
    canopy: 'border border-border bg-card text-card-foreground',
    tomato: 'bg-primary text-primary-foreground',
    chalk: 'bg-poster-chalk text-background',
    marigold: 'bg-poster-marigold text-background',
};

export const Poster = ({
    title,
    category,
    date,
    standsLine,
    tone,
    className,
    style,
}: PosterProps) => {
    return (
        <div
            className={cn(
                'flex flex-col justify-between gap-6 rounded-xl p-5',
                tones[tone],
                className,
            )}
            style={style}
        >
            <div>
                <p className="text-sm font-medium">{category}</p>
                <p className="font-heading mt-2 text-2xl leading-tight font-bold">
                    {title}
                </p>
            </div>
            <div className="text-sm tabular-nums">
                <p className="font-semibold">{date}</p>
                <p>{standsLine}</p>
            </div>
        </div>
    );
};
