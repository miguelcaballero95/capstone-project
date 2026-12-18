const organizerItems = [
    {
        title: 'Publish an event with its stands',
        copy: 'Add the address, dates, category, images and a venue map, then list each stand.',
    },
    {
        title: 'See pending and approved applications per stand',
        copy: 'Each stand on your event page shows its counts and a link to review.',
    },
    {
        title: 'Review every application in one list',
        copy: 'Filter by status, read the vendor’s message, then approve or reject.',
    },
    {
        title: 'Edit or delete an event at any time',
        copy: 'Deleting shows how many stands and applications go with it first.',
    },
    {
        title: 'Keep past events on their own page',
        copy: 'Finished events move out of your upcoming list.',
    },
];

const vendorItems = [
    'Browse upcoming events across Ontario',
    'Filter by category and city, or search',
    'Apply for the exact stand you want',
    'Track pending, approved and rejected applications',
    'Edit or withdraw a pending application',
];

export const Audiences = () => {
    return (
        <section className="container py-8 md:py-12">
            <div className="grid gap-12 md:grid-cols-[3fr_2fr] md:gap-0">
                <div className="md:pr-12">
                    <h2 className="text-[1.5625rem] leading-tight font-semibold">
                        For organizers
                    </h2>
                    <ul className="mt-6 space-y-5">
                        {organizerItems.map((item) => (
                            <li key={item.title}>
                                <p className="font-semibold">{item.title}</p>
                                <p className="text-muted-foreground mt-1 max-w-prose leading-relaxed">
                                    {item.copy}
                                </p>
                            </li>
                        ))}
                    </ul>
                </div>
                <div className="border-border md:border-l md:pl-12">
                    <h2 className="text-[1.5625rem] leading-tight font-semibold">
                        For vendors
                    </h2>
                    <ul className="mt-6 space-y-3">
                        {vendorItems.map((item) => (
                            <li key={item} className="leading-relaxed">
                                {item}
                            </li>
                        ))}
                    </ul>
                </div>
            </div>
        </section>
    );
};
