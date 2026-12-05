type Props = {
    message: string;
};

export const MissingDetail = ({ message }: Props) => {
    return <div> {message}</div>;
};
