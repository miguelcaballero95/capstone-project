interface Props {
    title: string;
    description?: string;
}

export const AuthHeader = ({ title, description }: Props) => {
    return (
        <div className="mb-8">
            <h1 className="text-[2.5rem] leading-[1.1] font-bold tracking-[-0.02em]">
                {title}
            </h1>
            {description && (
                <p className="text-muted-foreground mt-3 leading-relaxed">
                    {description}
                </p>
            )}
        </div>
    );
};
