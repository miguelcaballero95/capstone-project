import { buttonVariants } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import { Poster, type PosterProps } from './poster';

type PosterItem = Omit<PosterProps, 'className' | 'style'> & {
    size: string;
};

const columns: { offset: string; posters: PosterItem[] }[] = [
    {
        offset: 'lg:mt-6',
        posters: [
            {
                title: 'Waterloo Makers Fair',
                category: 'Arts & Crafts',
                date: 'Jun 14',
                standsLine: '6 of 12 stands open',
                tone: 'tomato',
                size: 'min-h-64',
            },
            {
                title: 'Kitchener Plant Swap',
                category: 'Home & Decor',
                date: 'May 31',
                standsLine: '4 of 8 stands open',
                tone: 'canopy',
                size: 'min-h-48',
            },
        ],
    },
    {
        offset: 'mt-12 lg:mt-20',
        posters: [
            {
                title: 'Hamilton Night Market',
                category: 'Food & Beverage',
                date: 'Jun 21',
                standsLine: '3 of 20 stands open',
                tone: 'chalk',
                size: 'min-h-60',
            },
            {
                title: 'Ottawa Vintage Weekend',
                category: 'Clothing & Accessories',
                date: 'Jul 5 - 6',
                standsLine: '9 of 15 stands open',
                tone: 'canopy',
                size: 'min-h-52',
            },
            {
                title: 'Oakville Wellness Market',
                category: 'Health & Beauty',
                date: 'Jun 28',
                standsLine: '7 of 14 stands open',
                tone: 'marigold',
                size: 'min-h-56',
            },
        ],
    },
    {
        offset: 'mt-4 lg:mt-12',
        posters: [
            {
                title: 'London Summer Sounds',
                category: 'Music & Entertainment',
                date: 'Aug 2',
                standsLine: '2 of 10 stands open',
                tone: 'chalk',
                size: 'min-h-48',
            },
            {
                title: 'Niagara Falls Food Truck Row',
                category: 'Food & Beverage',
                date: 'Jul 19',
                standsLine: '5 of 18 stands open',
                tone: 'canopy',
                size: 'min-h-64',
            },
        ],
    },
];

const startIndex = (columnIndex: number): number =>
    columns
        .slice(0, columnIndex)
        .reduce((total, column) => total + column.posters.length, 0);

interface Props {
    showRegister: boolean;
}

export const Hero = ({ showRegister }: Props) => {
    return (
        <section className="relative overflow-hidden">
            <div className="container py-12 md:py-16 lg:flex lg:min-h-208 lg:items-center lg:py-16">
                <div className="lg:w-1/2 lg:pr-8">
                    <h1 className="text-[2.5rem] leading-none font-bold tracking-[-0.03em] text-balance md:text-[3.5rem] lg:text-[4rem] xl:text-[4.5rem]">
                        Find a stand at Ontario's markets. Fill the stands at
                        yours.
                    </h1>
                    <p className="text-muted-foreground mt-6 max-w-prose text-lg leading-relaxed">
                        One place for Ontario's market organizers and the
                        vendors who sell at them.
                    </p>
                    {showRegister && (
                        <div className="mt-8 flex flex-wrap items-center gap-x-6 gap-y-4">
                            <Link
                                href="/register"
                                className={cn(
                                    buttonVariants({ size: 'lg' }),
                                    'h-11 px-5 text-base',
                                )}
                                data-test="hero-register-link"
                            >
                                Create an account
                            </Link>
                        </div>
                    )}
                </div>
            </div>
            <div
                aria-hidden="true"
                className="hidden max-h-104 gap-4 overflow-hidden pl-6 md:flex md:pl-8 lg:absolute lg:inset-y-0 lg:right-0 lg:left-1/2 lg:max-h-none lg:gap-5 lg:pl-0"
            >
                {columns.map((column, columnIndex) => (
                    <div
                        key={column.posters[0].title}
                        className={`flex w-44 shrink-0 flex-col gap-4 sm:w-52 lg:w-60 lg:gap-5 xl:w-64 2xl:w-72 ${column.offset}`}
                    >
                        {column.posters.map(({ size, ...poster }, index) => (
                            <Poster
                                key={poster.title}
                                {...poster}
                                className={`animate-in fade-in slide-in-from-bottom-2 fill-mode-both duration-500 ${size}`}
                                style={{
                                    animationDelay: `${150 + (startIndex(columnIndex) + index) * 60}ms`,
                                }}
                            />
                        ))}
                    </div>
                ))}
            </div>
        </section>
    );
};
