import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';

type Props = {
    defaultValue?: string;
    error?: string;
};

export const MessageField = ({ defaultValue, error }: Props) => {
    return (
        <div className="space-y-2">
            <Label htmlFor="message">Message of interest</Label>
            <p id="message-help" className="text-muted-foreground text-sm">
                Tell the organizer why this stand is a good fit for you. Up to
                1,000 characters.
            </p>
            <Textarea
                id="message"
                name="message"
                rows={6}
                defaultValue={defaultValue}
                aria-describedby="message-help"
                aria-invalid={!!error}
                className="bg-card min-h-40"
            />
            {error && (
                <p className="text-destructive text-sm font-medium">{error}</p>
            )}
        </div>
    );
};
