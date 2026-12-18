const steps = [
    {
        title: 'Organizers list an event.',
        copy: 'Add dates, address, category, images and a venue map, then add each stand with a label and size.',
    },
    {
        title: 'Vendors find it.',
        copy: 'Filter upcoming events by category and city, or search by name.',
    },
    {
        title: 'Vendors apply for a stand.',
        copy: 'Send a short message with the application.',
    },
    {
        title: 'Organizers decide.',
        copy: 'Approve or reject each application. Vendors see the status, and can edit or delete while it is pending.',
    },
];

export const HowItWorks = () => {
    return (
        <section className="container py-8 md:py-12">
            <h2 className="text-[1.5625rem] leading-tight font-semibold">
                How it works
            </h2>
            <ol className="border-border mt-8 grid divide-y border-y md:grid-cols-4 md:divide-x md:divide-y-0">
                {steps.map((step, index) => (
                    <li
                        key={step.title}
                        className="py-6 md:px-6 md:first:pl-0 md:last:pr-0"
                    >
                        <p className="font-heading text-muted-foreground text-[1.5625rem] leading-none font-semibold tabular-nums">
                            {index + 1}
                        </p>
                        <h3 className="mt-4 text-xl leading-snug font-semibold">
                            {step.title}
                        </h3>
                        <p className="text-muted-foreground mt-2 leading-relaxed">
                            {step.copy}
                        </p>
                    </li>
                ))}
            </ol>
        </section>
    );
};
