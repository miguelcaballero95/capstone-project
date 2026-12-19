import { Poster, type PosterProps } from '@/components/home/poster';

type RailPoster = Omit<PosterProps, 'className' | 'style'> & {
    size: string;
};

const columns: { offset: string; posters: RailPoster[] }[] = [
    {
        offset: 'mt-24',
        posters: [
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
            {
                title: 'Kitchener Plant Swap',
                category: 'Home & Decor',
                date: 'May 31',
                standsLine: '4 of 8 stands open',
                tone: 'chalk',
                size: 'min-h-48',
            },
        ],
    },
    {
        offset: 'mt-8',
        posters: [
            {
                title: 'London Summer Sounds',
                category: 'Music & Entertainment',
                date: 'Aug 2',
                standsLine: '2 of 10 stands open',
                tone: 'tomato',
                size: 'min-h-64',
            },
            {
                title: 'Niagara Falls Food Truck Row',
                category: 'Food & Beverage',
                date: 'Jul 19',
                standsLine: '5 of 18 stands open',
                tone: 'canopy',
                size: 'min-h-64',
            },
            {
                title: 'Hamilton Night Market',
                category: 'Food & Beverage',
                date: 'Jun 21',
                standsLine: '3 of 20 stands open',
                tone: 'chalk',
                size: 'min-h-52',
            },
        ],
    },
];

export const AuthRail = () => {
    return (
        <div
            aria-hidden="true"
            className="absolute inset-y-0 right-0 hidden w-2/5 overflow-hidden lg:block"
        >
            <div className="-mr-12 flex justify-end gap-5">
                {columns.map((column) => (
                    <div
                        key={column.posters[0].title}
                        className={`flex w-52 shrink-0 flex-col gap-5 xl:w-60 ${column.offset}`}
                    >
                        {column.posters.map(({ size, ...poster }) => (
                            <Poster
                                key={poster.title}
                                {...poster}
                                className={size}
                            />
                        ))}
                    </div>
                ))}
            </div>
        </div>
    );
};
