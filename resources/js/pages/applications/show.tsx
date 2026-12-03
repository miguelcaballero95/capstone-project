import { ApplicationType } from "@/types/event";

type Props = {
    application: ApplicationType;
};

export default function ShowApplicationPage({ application }: Props) {
    return (
        <div>
            <h1>Show Application</h1>
        </div>
    );
}
