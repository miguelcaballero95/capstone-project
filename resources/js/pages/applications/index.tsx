import { ApplicationType } from "@/types/event";

type Props = {
    applications: ApplicationType[];
};

export default function IndexApplicationPage({ applications }: Props) {
    return (
        <div>
            <h1>Index Application</h1>
        </div>
    );
}
